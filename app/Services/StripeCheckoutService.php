<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Stripe;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeCheckoutService
{
    public function __construct()
    {
        Stripe::setApiKey(config('stripe.secret'));
    }

    public function isConfigured(): bool
    {
        $key = trim((string) config('stripe.key'));
        $secret = trim((string) config('stripe.secret'));

        if ($key === '' || $secret === '') {
            return false;
        }

        // Treat example/placeholder values as unconfigured (local paid fallback).
        if (str_contains($key, 'xxx') || str_contains($secret, 'xxx')) {
            return false;
        }

        return str_starts_with($key, 'pk_') && str_starts_with($secret, 'sk_');
    }

    public function createSession(Order $order): Session
    {
        if (! $this->isConfigured()) {
            throw new UnexpectedValueException('Stripe is not configured. Set STRIPE_KEY and STRIPE_SECRET in .env.');
        }

        $order->loadMissing('items');

        $lineItems = $order->items->map(function ($item) {
            return [
                'quantity' => $item->quantity,
                'price_data' => [
                    'currency' => config('stripe.currency', 'gbp'),
                    'unit_amount' => (int) round(((float) $item->unit_price) * 100),
                    'product_data' => [
                        'name' => $item->product_name,
                        'metadata' => [
                            'product_slug' => $item->product_slug,
                        ],
                    ],
                ],
            ];
        })->values()->all();

        if ((float) $order->shipping_amount > 0) {
            $lineItems[] = [
                'quantity' => 1,
                'price_data' => [
                    'currency' => config('stripe.currency', 'gbp'),
                    'unit_amount' => (int) round(((float) $order->shipping_amount) * 100),
                    'product_data' => [
                        'name' => $order->shipping_method_label ?: 'Shipping',
                    ],
                ],
            ];
        }

        $sessionParams = [
            'mode' => 'payment',
            'customer_email' => $order->email,
            'client_reference_id' => (string) $order->id,
            'metadata' => [
                'order_id' => (string) $order->id,
                'order_number' => $order->order_number,
            ],
            'line_items' => $lineItems,
            'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel', $order),
        ];

        if ((float) $order->discount_amount > 0) {
            $coupon = $this->createOneTimeCoupon((float) $order->discount_amount, $order->discount_code ?: 'FIRST10');
            $sessionParams['discounts'] = [['coupon' => $coupon->id]];
        }

        $session = Session::create($sessionParams);

        $order->update([
            'stripe_checkout_session_id' => $session->id,
            'payment_method' => 'stripe',
            'status' => 'pending',
        ]);

        return $session;
    }

    public function retrieveSession(string $sessionId): Session
    {
        return Session::retrieve($sessionId);
    }

    public function expire(Order $order): void
    {
        if (! $this->isConfigured() || blank($order->stripe_checkout_session_id)) {
            return;
        }

        try {
            $session = Session::retrieve($order->stripe_checkout_session_id);
            if ($session->status === 'open') {
                $session->expire();
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function markOrderPaidFromSession(Order $order, Session $session): Order
    {
        if ($order->status === 'paid' || $order->status === 'processing' || $order->status === 'shipped' || $order->status === 'completed') {
            return $order;
        }

        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $order->payment_method ?: 'stripe',
            'stripe_checkout_session_id' => $session->id,
            'stripe_payment_intent_id' => is_string($session->payment_intent)
                ? $session->payment_intent
                : ($session->payment_intent->id ?? $order->stripe_payment_intent_id),
        ]);

        if ($order->cart) {
            $order->cart->update(['status' => 'converted']);
        }

        $order = $order->fresh(['items']);

        try {
            app(\App\Services\AffiliateService::class)->attributeOrder($order);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Affiliate attribution failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
        }

        app(OrderMailer::class)->paid($order);
        app(EvoraOrderClient::class)->push($order);

        return $order;
    }

    public function constructEvent(string $payload, string $signature): \Stripe\Event
    {
        $secret = config('stripe.webhook_secret');

        if (blank($secret)) {
            throw new UnexpectedValueException('STRIPE_WEBHOOK_SECRET is not set.');
        }

        try {
            return Webhook::constructEvent($payload, $signature, $secret);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook signature failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function createOneTimeCoupon(float $amount, string $name): \Stripe\Coupon
    {
        return \Stripe\Coupon::create([
            'amount_off' => (int) round($amount * 100),
            'currency' => config('stripe.currency', 'gbp'),
            'duration' => 'once',
            'name' => $name,
        ]);
    }
}
