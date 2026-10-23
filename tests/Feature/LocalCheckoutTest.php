<?php

namespace Tests\Feature;

use App\Mail\OrderAlertMail;
use App\Mail\OrderConfirmedMail;
use App\Mail\PaymentLinkMail;
use App\Models\Order;
use App\Models\Product;
use App\Services\RoyalMail\RoyalMailShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LocalCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_emails_a_payment_link_instead_of_taking_payment(): void
    {
        Mail::fake();
        $this->seed();

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());
        $this->assertNotNull($shippingKey);

        $this->get(route('home'))->assertOk();

        $this->post(route('cart.store', $product), ['quantity' => 1])
            ->assertRedirect(route('cart.show'));

        $this->get(route('checkout.show'))
            ->assertOk()
            ->assertDontSee('Your basket is empty')
            ->assertSee('Checkout')
            ->assertSee('emails you a payment link')
            ->assertDontSee('Bank transfer')
            ->assertDontSee('Place order (dev)')
            ->assertDontSee('Pay with Stripe');

        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Customer',
            'email' => 'checkout.test@example.com',
            'phone' => '07700900123',
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_method' => $shippingKey,
            'research_confirm' => '1',
            'notes' => 'Local checkout test',
        ])->assertRedirect(route('checkout.success'));

        $order = Order::query()->where('email', 'checkout.test@example.com')->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertSame('pending', $order->status);
        $this->assertSame('payment_link', $order->payment_method);
        $this->assertNotNull($order->payment_token);
        $this->assertGreaterThan(0, (float) $order->total);
        $this->assertNull($order->paid_at);

        Mail::assertSent(PaymentLinkMail::class, function (PaymentLinkMail $mail) use ($order) {
            return $mail->hasTo('checkout.test@example.com')
                && $mail->order->is($order)
                && str_contains($mail->paymentUrl, $order->payment_token);
        });

        $this->get(route('checkout.success'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Check your email')
            ->assertSee('checkout.test@example.com')
            ->assertSee('Pay £')
            ->assertSee('Evora')
            ->assertSee(rtrim((string) config('services.catalogue.url'), '/').'/products')
            ->assertDontSee('Daily vitamins')
            ->assertDontSee('04-00-75')
            ->assertDontSee('94753016');
    }

    public function test_payment_link_marks_order_paid_in_local_dev(): void
    {
        Mail::fake();
        $this->seed();

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());

        $this->post(route('cart.store', $product), ['quantity' => 1]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Customer',
            'email' => 'checkout.test@example.com',
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_method' => $shippingKey,
            'research_confirm' => '1',
        ]);

        $order = Order::query()->where('email', 'checkout.test@example.com')->latest('id')->firstOrFail();

        $this->get(route('checkout.pay', ['order' => $order->order_number, 'token' => 'wrong-token']))
            ->assertNotFound();

        $this->get(route('checkout.pay', ['order' => $order->order_number, 'token' => $order->payment_token]))
            ->assertOk()
            ->assertSee('Pay to dispatch')
            ->assertSee($order->order_number);

        $this->post(route('checkout.pay.start', ['order' => $order->order_number, 'token' => $order->payment_token]))
            ->assertRedirect(route('checkout.success'));

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertSame('dev', $order->payment_method);
        $this->assertNotNull($order->paid_at);

        Mail::assertSent(OrderConfirmedMail::class, function (OrderConfirmedMail $mail) use ($order) {
            return $mail->hasTo('checkout.test@example.com')
                && $mail->order->order_number === $order->order_number;
        });
        Mail::assertSent(OrderAlertMail::class, fn (OrderAlertMail $mail) => $mail->hasTo(config('alerts.email')));

        $order->markPaid();
        Mail::assertSent(OrderConfirmedMail::class, 1);

        $this->get(route('checkout.success', ['order_number' => $order->order_number]))
            ->assertOk()
            ->assertSee('A confirmation is on its way to checkout.test@example.com');
    }
}
