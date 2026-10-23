<?php

namespace App\Services;

use App\Mail\OrderAlertMail;
use App\Mail\OrderConfirmedMail;
use App\Mail\OrderDispatchedMail;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class OrderMailer
{
    public function paid(Order $order): void
    {
        $order->loadMissing('items');

        if (filled($order->email)) {
            $this->send(fn () => Mail::to($order->email)->send(new OrderConfirmedMail($order)));
        }

        $shop = config('alerts.email');
        if (filled($shop)) {
            $this->send(fn () => Mail::to($shop)->send(new OrderAlertMail($order)));
        }
    }

    public function dispatched(Order $order): void
    {
        $order->loadMissing('items');

        if (blank($order->email) || blank($order->royal_mail_tracking_number)) {
            return;
        }

        if (str_starts_with((string) $order->royal_mail_shipment_id, 'DEMO-')) {
            return;
        }

        $this->send(fn () => Mail::to($order->email)->send(new OrderDispatchedMail($order)));
    }

    private function send(\Closure $send): void
    {
        try {
            $send();
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
