<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class EvoraOrderClient
{
    public function configured(): bool
    {
        return $this->baseUrl() !== '';
    }

    public function push(Order $order): bool
    {
        if (! $this->configured()) {
            return false;
        }

        $order->loadMissing('items.product');

        try {
            $request = Http::acceptJson()->timeout(8);
            if ($this->token() !== '') {
                $request = $request->withToken($this->token());
            }

            $request->post($this->baseUrl().'/api/orders', $this->payload($order))->throw();

            return true;
        } catch (RequestException $exception) {
            report($exception);

            return false;
        }
    }

    public function forget(Order $order): bool
    {
        if (! $this->configured()) {
            return false;
        }

        try {
            $request = Http::acceptJson()->timeout(8);
            if ($this->token() !== '') {
                $request = $request->withToken($this->token());
            }

            $request->delete($this->baseUrl().'/api/orders/'.rawurlencode($order->order_number))->throw();

            return true;
        } catch (RequestException $exception) {
            report($exception);

            return false;
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Order $order): array
    {
        return [
            'order_number' => $order->order_number,
            'email' => $order->email,
            'customer_name' => $order->customer_name,
            'phone' => $order->phone,
            'status' => $order->status,
            'subtotal' => (float) $order->subtotal,
            'discount_amount' => (float) $order->discount_amount,
            'total' => (float) $order->total,
            'discount_code' => $order->discount_code,
            'notes' => $order->notes,
            'payment_method' => $order->payment_method,
            'stripe_checkout_session_id' => $order->stripe_checkout_session_id,
            'stripe_payment_intent_id' => $order->stripe_payment_intent_id,
            'paid_at' => $order->paid_at?->toIso8601String(),
            'shipping_method' => $order->shipping_method,
            'shipping_method_label' => $order->shipping_method_label,
            'shipping_amount' => (float) $order->shipping_amount,
            'shipping_line1' => $order->shipping_line1,
            'shipping_line2' => $order->shipping_line2,
            'shipping_city' => $order->shipping_city,
            'shipping_county' => $order->shipping_county,
            'shipping_postcode' => $order->shipping_postcode,
            'shipping_country' => $order->shipping_country,
            'royal_mail_tracking_number' => $order->royal_mail_tracking_number,
            'shipped_at' => $order->shipped_at?->toIso8601String(),
            'created_at' => $order->created_at?->toIso8601String(),
            'items' => $order->items->map(fn ($item) => [
                'product_name' => $item->product_name,
                'product_slug' => $item->product_slug,
                'external_variant_id' => $item->product?->external_variant_id,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'line_total' => (float) $item->line_total,
            ])->values()->all(),
        ];
    }

    private function baseUrl(): string
    {
        $url = rtrim((string) config('services.catalogue.url'), '/');
        if ($url !== '') {
            return $url;
        }

        if (app()->runningUnitTests()) {
            return '';
        }

        return 'https://evorapharma.co.uk';
    }

    private function token(): string
    {
        return (string) config('services.catalogue.coupon_token');
    }
}
