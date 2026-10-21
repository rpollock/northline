<?php

namespace App\Services;

use App\Mail\PaymentLinkMail;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PaymentLinkService
{
    public function tokenFor(Order $order): string
    {
        if (filled($order->payment_token)) {
            return $order->payment_token;
        }

        $order->forceFill([
            'payment_token' => Str::random(48),
        ])->save();

        return $order->payment_token;
    }

    public function url(Order $order): string
    {
        return route('checkout.pay', [
            'order' => $order->order_number,
            'token' => $this->tokenFor($order),
        ]);
    }

    public function matches(Order $order, string $token): bool
    {
        return filled($order->payment_token)
            && hash_equals($order->payment_token, $token);
    }

    public function send(Order $order): void
    {
        $order->loadMissing('items');

        Mail::to($order->email)->send(new PaymentLinkMail(
            $order,
            $this->url($order),
        ));
    }
}
