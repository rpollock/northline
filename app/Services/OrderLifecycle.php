<?php

namespace App\Services;

use App\Models\Order;
use RuntimeException;

class OrderLifecycle
{
    public function cancel(Order $order, bool $push = true): Order
    {
        if ($order->status !== 'cancelled') {
            if (! $order->isPaid()) {
                app(StripeCheckoutService::class)->expire($order);
            }

            $order->update(['status' => 'cancelled']);
        }

        $order = $order->fresh();

        if ($push) {
            app(EvoraOrderClient::class)->push($order);
        }

        return $order;
    }

    public function deleteUnpaid(Order $order, bool $tellCatalogue = true): void
    {
        if ($order->isPaid()) {
            throw new RuntimeException('Paid orders can be cancelled, not deleted.');
        }

        app(StripeCheckoutService::class)->expire($order);

        if ($tellCatalogue) {
            app(EvoraOrderClient::class)->forget($order);
        }

        $order->delete();
    }
}
