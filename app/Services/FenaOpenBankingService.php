<?php

namespace App\Services;

use App\Models\Order;
use Fena\PaymentSDK\Connection;
use Fena\PaymentSDK\DeliveryAddress;
use Fena\PaymentSDK\Error;
use Fena\PaymentSDK\Item;
use Fena\PaymentSDK\Payment;
use Fena\PaymentSDK\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use UnexpectedValueException;

class FenaOpenBankingService
{
    public function isConfigured(): bool
    {
        $id = trim((string) config('fena.integration_id'));
        $secret = trim((string) config('fena.integration_secret'));
        $bank = trim((string) config('fena.bank_account_id'));

        if ($id === '' || $secret === '' || $bank === '') {
            return false;
        }

        foreach ([$id, $secret, $bank] as $value) {
            $lower = strtolower($value);
            if (str_contains($lower, 'xxx') || str_contains($lower, 'placeholder')) {
                return false;
            }
        }

        return true;
    }

    public function createPaymentLink(Order $order): string
    {
        if (! $this->isConfigured()) {
            throw new UnexpectedValueException('Fena is not configured. Set FENA_INTEGRATION_ID, FENA_INTEGRATION_SECRET and FENA_BANK_ACCOUNT_ID.');
        }

        $order->loadMissing('items');
        $connection = $this->connection();
        $amount = number_format((float) $order->total, 2, '.', '');
        $reference = $this->referenceFor($order);

        $payment = Payment::createPayment(
            $connection,
            $amount,
            $reference,
            (string) config('fena.bank_account_id'),
            route('checkout.fena', $order)
        );
        $this->throwIfError($payment, 'Unable to create Fena payment');

        $user = $this->customerUser($order);
        if ($user instanceof User) {
            $payment->setUser($user);
        }

        $address = $this->deliveryAddress($order);
        if ($address instanceof DeliveryAddress) {
            $payment->setDeliveryAddress($address);
        }

        foreach ($order->items as $item) {
            $sdkItem = Item::createItem(
                (string) Str::limit($item->product_name ?: 'Product', 80, ''),
                max(1, (int) $item->quantity)
            );
            if ($sdkItem instanceof Item) {
                $payment->addItem($sdkItem);
            }
        }

        $link = $payment->process();
        $this->throwIfError($link, 'Unable to start Fena pay-by-bank');

        $hashedId = $payment->getHashedId();
        $order->update([
            'payment_method' => 'open_banking',
            'fena_hashed_id' => is_string($hashedId) && $hashedId !== '' ? $hashedId : $order->fena_hashed_id,
            'status' => 'pending',
        ]);

        return (string) $link;
    }

    public function markPaidIfComplete(Order $order, ?string $fenaPaymentId = null): Order
    {
        if ($order->isPaid()) {
            return $order;
        }

        $extra = ['payment_method' => $order->payment_method ?: 'open_banking'];
        if (filled($fenaPaymentId)) {
            $extra['fena_payment_id'] = $fenaPaymentId;
        }

        return $order->markPaid($extra);
    }

    public function reconcileFromHashedId(Order $order): Order
    {
        if ($order->isPaid() || blank($order->fena_hashed_id)) {
            return $order;
        }

        $statusUrl = rtrim((string) config('fena.status_url'), '/').'/'.$order->fena_hashed_id;

        try {
            $response = Http::timeout(15)->acceptJson()->get($statusUrl);
            if (! $response->successful()) {
                return $order;
            }

            $payload = $response->json();
            if (! is_array($payload)) {
                return $order;
            }

            if ($this->payloadLooksPaid($payload)) {
                $paymentId = $this->stringFrom($payload, ['id', 'paymentId', 'payment_id']);

                return $this->markPaidIfComplete($order, $paymentId);
            }
        } catch (\Throwable $e) {
            Log::warning('Fena status check failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $order;
    }

    public function handleWebhook(Request $request): Order
    {
        $token = $this->extractToken($request);
        if ($token !== null) {
            $claims = $this->decodeJwt($token);
            $reference = isset($claims['orderID']) ? (string) $claims['orderID'] : (isset($claims['reference']) ? (string) $claims['reference'] : null);
            $order = $this->findOrder($reference);
            if (! $order) {
                throw new UnexpectedValueException('Fena webhook order not found.');
            }

            $amount = number_format((float) $order->total, 2, '.', '');
            if (isset($claims['requestAmount']) && number_format((float) $claims['requestAmount'], 2, '.', '') !== $amount) {
                throw new UnexpectedValueException('Fena webhook amount does not match the order.');
            }

            $terminal = $claims['terminal'] ?? null;
            if (is_string($terminal) && $terminal !== '' && $terminal !== (string) config('fena.integration_id')) {
                throw new UnexpectedValueException('Fena webhook terminal does not match this shop.');
            }

            return $this->markPaidIfComplete($order, isset($claims['id']) ? (string) $claims['id'] : null);
        }

        $payload = $request->all();
        $status = strtolower((string) ($payload['status'] ?? $payload['paymentStatus'] ?? ''));
        $reference = $payload['reference'] ?? $payload['orderID'] ?? $payload['order_number'] ?? null;
        $order = $this->findOrder(is_string($reference) ? $reference : null);

        if (! $order) {
            throw new UnexpectedValueException('Fena webhook order not found.');
        }

        if ($status !== '' && ! $this->statusLooksPaid($status)) {
            return $order;
        }

        return $this->markPaidIfComplete(
            $order,
            $this->stringFrom($payload, ['id', 'paymentId', 'payment_id'])
        );
    }

    public function statusLooksPaid(string $status): bool
    {
        $status = strtolower(trim($status));

        return in_array($status, ['completed', 'complete', 'paid', 'success', 'successful', 'settled', 'filled'], true);
    }

    protected function connection(): Connection
    {
        $connection = Connection::createConnection(
            (string) config('fena.integration_id'),
            (string) config('fena.integration_secret')
        );
        $this->throwIfError($connection, 'Invalid Fena credentials');

        return $connection;
    }

    protected function referenceFor(Order $order): string
    {
        $reference = preg_replace('/[^A-Za-z0-9\-]/', '', (string) $order->order_number) ?: ('AP'.$order->id);

        return Str::limit($reference, 12, '');
    }

    protected function customerUser(Order $order): User|Error|null
    {
        $parts = preg_split('/\s+/', trim((string) $order->customer_name), 2) ?: [];
        $user = User::createUser(
            $order->email,
            $parts[0] ?? $order->customer_name,
            $parts[1] ?? '',
            $order->phone
        );

        return $user instanceof Error ? null : $user;
    }

    protected function deliveryAddress(Order $order): DeliveryAddress|Error|null
    {
        if (blank($order->shipping_line1) || blank($order->shipping_city) || blank($order->shipping_postcode)) {
            return null;
        }

        $address = DeliveryAddress::createDeliveryAddress(
            (string) $order->shipping_line1,
            (string) ($order->shipping_line2 ?: ' '),
            (string) $order->shipping_postcode,
            (string) $order->shipping_city,
            'GB'
        );

        return $address instanceof Error ? null : $address;
    }

    protected function findOrder(?string $reference): ?Order
    {
        if (blank($reference)) {
            return null;
        }

        return Order::query()
            ->where(function ($query) use ($reference) {
                $query->where('order_number', $reference)
                    ->orWhere('fena_hashed_id', $reference)
                    ->orWhere('fena_payment_id', $reference);
            })
            ->first();
    }

    protected function payloadLooksPaid(array $payload): bool
    {
        foreach (['status', 'paymentStatus', 'state', 'payment_status'] as $key) {
            if (isset($payload[$key]) && $this->statusLooksPaid((string) $payload[$key])) {
                return true;
            }
        }

        if (isset($payload['result']) && is_array($payload['result'])) {
            return $this->payloadLooksPaid($payload['result']);
        }

        return false;
    }

    protected function stringFrom(array $payload, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (isset($payload[$key]) && is_scalar($payload[$key]) && (string) $payload[$key] !== '') {
                return (string) $payload[$key];
            }
        }

        return null;
    }

    protected function extractToken(Request $request): ?string
    {
        $token = $request->input('token') ?: $request->json('token');
        if (is_string($token) && substr_count($token, '.') === 2) {
            return $token;
        }

        $raw = trim($request->getContent());
        if ($raw !== '' && substr_count($raw, '.') === 2 && ! str_starts_with($raw, '{')) {
            return $raw;
        }

        return null;
    }

    protected function decodeJwt(string $jwt): array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            throw new UnexpectedValueException('Invalid Fena notification token.');
        }

        [$header, $payload, $signature] = $parts;
        $secret = (string) config('fena.integration_secret');
        $expected = $this->base64UrlEncode(hash_hmac('sha512', $header.'.'.$payload, $secret, true));

        if (! hash_equals($expected, $signature)) {
            throw new UnexpectedValueException('Fena notification signature failed.');
        }

        $decoded = json_decode($this->base64UrlDecode($payload), true);
        if (! is_array($decoded) || ! isset($decoded['orderID'], $decoded['requestAmount'])) {
            throw new UnexpectedValueException('Fena notification payload is invalid.');
        }

        if (isset($decoded['exp']) && (int) $decoded['exp'] < time()) {
            throw new UnexpectedValueException('Fena notification token has expired.');
        }

        return $decoded;
    }

    protected function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    protected function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder > 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/')) ?: '';
    }

    protected function throwIfError(mixed $result, string $fallback): void
    {
        if ($result instanceof Error) {
            throw new UnexpectedValueException($result->getMessage() ?: $fallback);
        }
    }
}
