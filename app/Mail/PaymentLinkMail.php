<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $paymentUrl,
    ) {}

    public function envelope(): Envelope
    {
        $total = number_format((float) $this->order->total, 2);

        return new Envelope(
            subject: 'Pay £'.$total.' for order '.$this->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.payment-link',
            text: 'emails.payment-link-text',
        );
    }
}
