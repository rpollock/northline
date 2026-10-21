<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MolliePaymentService
{
    public function isConfigured(): bool
    {
        return filled(config('mollie.api_key'));
    }

    public function createPayment(Order $order): string
    {
        $token = app(PaymentLinkService::class)->tokenFor($order);
        $payment = $this->client()
            ->withHeaders(['Idempotency-Key' => 'northline-order-'.$order->id.'-'.Str::uuid()])
            ->post($this->url('/payments'), [
                'amount' => [
                    'currency' => strtoupper((string) config('mollie.currency', 'GBP')),
                    'value' => number_format((float) $order->total, 2, '.', ''),
                ],
                'description' => config('app.name').' order '.$order->order_number,
                'redirectUrl' => route('checkout.mollie.return', [
                    'order' => $order->order_number,
                    'token' => $token,
                ]),
                'cancelUrl' => route('checkout.cancel', ['order' => $order->id]),
                'webhookUrl' => route('mollie.webhook'),
                'metadata' => [
                    'order_id' => (string) $order->id,
                    'order_number' => $order->order_number,
                ],
            ])
            ->throw()
            ->json();

        $paymentId = (string) ($payment['id'] ?? '');
        $checkoutUrl = (string) data_get($payment, '_links.checkout.href', '');

        if ($paymentId === '' || $checkoutUrl === '') {
            throw new RuntimeException('Mollie did not return a payment ID and checkout URL.');
        }

        $order->update([
            'payment_method' => 'mollie',
            'mollie_payment_id' => $paymentId,
            'mollie_payment_status' => (string) ($payment['status'] ?? 'open'),
        ]);

        return $checkoutUrl;
    }

    public function reconcile(Order $order, ?string $paymentId = null): Order
    {
        $paymentId ??= $order->mollie_payment_id;
        if (blank($paymentId) || ($order->mollie_payment_id && ! hash_equals($order->mollie_payment_id, $paymentId))) {
            throw new RuntimeException('Mollie payment does not match this order.');
        }

        $payment = $this->client()
            ->get($this->url('/payments/'.rawurlencode($paymentId)))
            ->throw()
            ->json();

        $this->assertPaymentMatchesOrder($payment, $order);

        $status = (string) ($payment['status'] ?? 'unknown');
        $order->update(['mollie_payment_status' => $status]);

        if ($status === 'paid') {
            return $order->markPaid([
                'payment_method' => 'mollie',
                'mollie_payment_id' => $paymentId,
                'mollie_payment_status' => $status,
            ]);
        }

        return $order->fresh('items');
    }

    private function assertPaymentMatchesOrder(array $payment, Order $order): void
    {
        $metadataOrderId = (string) data_get($payment, 'metadata.order_id', '');
        $currency = strtoupper((string) data_get($payment, 'amount.currency', ''));
        $value = (string) data_get($payment, 'amount.value', '');

        if (
            $metadataOrderId !== (string) $order->id
            || $currency !== strtoupper((string) config('mollie.currency', 'GBP'))
            || $value !== number_format((float) $order->total, 2, '.', '')
        ) {
            throw new RuntimeException('Mollie payment details do not match the order.');
        }
    }

    private function client(): PendingRequest
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Mollie is not configured.');
        }

        return Http::acceptJson()
            ->asJson()
            ->withToken((string) config('mollie.api_key'))
            ->timeout(10)
            ->retry(2, 200);
    }

    private function url(string $path): string
    {
        return rtrim((string) config('mollie.base_url'), '/').$path;
    }
}
