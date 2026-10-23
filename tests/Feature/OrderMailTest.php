<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmedMail;
use App\Mail\OrderDispatchedMail;
use App\Models\Order;
use App\Services\OrderMailer;
use App\Services\StripeCheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;
use Tests\TestCase;

class OrderMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_live_tracking_number_emails_the_customer_once(): void
    {
        Mail::fake();

        $order = Order::query()->create([
            'email' => 'buyer@example.com',
            'customer_name' => 'Test Buyer',
            'status' => 'shipped',
            'subtotal' => 10,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total' => 10,
            'royal_mail_shipment_id' => 'SHIP123',
            'royal_mail_tracking_number' => 'AB123456789GB',
            'shipping_method_label' => 'Royal Mail Special Delivery Guaranteed by 1pm',
        ]);

        app(OrderMailer::class)->dispatched($order);

        Mail::assertSent(OrderDispatchedMail::class, function (OrderDispatchedMail $mail) {
            return $mail->hasTo('buyer@example.com')
                && str_contains($mail->envelope()->subject, 'is on its way');
        });
    }

    public function test_a_demo_label_does_not_email_a_tracking_number(): void
    {
        Mail::fake();

        $order = Order::query()->create([
            'email' => 'buyer@example.com',
            'customer_name' => 'Test Buyer',
            'status' => 'shipped',
            'subtotal' => 10,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total' => 10,
            'royal_mail_shipment_id' => 'DEMO-ABCDEFGH',
            'royal_mail_tracking_number' => 'RMABCDEFGHIJ',
        ]);

        app(OrderMailer::class)->dispatched($order);

        Mail::assertNothingSent();
    }

    public function test_stripe_payment_confirms_the_order_once(): void
    {
        Mail::fake();

        $order = Order::query()->create([
            'email' => 'buyer@example.com',
            'customer_name' => 'Test Buyer',
            'status' => 'pending',
            'subtotal' => 10,
            'discount_amount' => 0,
            'shipping_amount' => 8.99,
            'total' => 18.99,
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_country' => 'GB',
        ]);

        $session = Session::constructFrom([
            'id' => 'cs_test_mail',
            'payment_status' => 'paid',
            'status' => 'complete',
            'payment_intent' => 'pi_test_mail',
        ]);

        app(StripeCheckoutService::class)->markOrderPaidFromSession($order, $session);
        app(StripeCheckoutService::class)->markOrderPaidFromSession($order->fresh(), $session);

        Mail::assertSent(OrderConfirmedMail::class, function (OrderConfirmedMail $mail) use ($order) {
            return $mail->hasTo('buyer@example.com')
                && $mail->order->order_number === $order->order_number;
        });
        Mail::assertSent(OrderConfirmedMail::class, 1);
    }
}
