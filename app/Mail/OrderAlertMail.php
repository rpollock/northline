<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address((string) (config('mail.from.address') ?: config('business.email')), 'Evora Pharma'),
            subject: 'Someone placed an order · '.$this->order->customer_name.' · £'.number_format((float) $this->order->total, 2),
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.order-alert',
            text: 'emails.order-alert-text',
        );
    }
}
