<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderDispatchedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address((string) (config('mail.from.address') ?: config('business.email')), 'Evora Pharma'),
            subject: 'Order '.$this->order->order_number.' is on its way',
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.order-dispatched',
            text: 'emails.order-dispatched-text',
        );
    }
}
