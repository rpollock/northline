<?php

namespace Tests\Feature;

use App\Mail\PaymentLinkMail;
use App\Models\Order;
use App\Models\Product;
use App\Services\FenaOpenBankingService;
use App\Services\RoyalMail\RoyalMailShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FenaCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_does_not_offer_bank_transfer(): void
    {
        $this->mockFenaConfigured();
        $this->seed();

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();

        $this->post(route('cart.store', $product), ['quantity' => 1])
            ->assertRedirect(route('cart.show'));

        $this->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Checkout')
            ->assertSee('emails you a payment link')
            ->assertDontSee('Bank transfer')
            ->assertDontSee('Place order (dev)');
    }

    public function test_checkout_emails_payment_link_when_fena_is_configured(): void
    {
        Mail::fake();
        $this->mockFenaConfigured();
        $this->seed();
        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());

        $this->post(route('cart.store', $product), ['quantity' => 1]);

        $this->post(route('checkout.store'), $this->checkoutPayload($shippingKey))
            ->assertRedirect(route('checkout.success'));

        $order = Order::query()->where('email', 'checkout.test@example.com')->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertSame('pending', $order->status);
        $this->assertSame('payment_link', $order->payment_method);
        $this->assertNull($order->paid_at);

        Mail::assertSent(PaymentLinkMail::class, fn (PaymentLinkMail $mail) => $mail->hasTo('checkout.test@example.com'));

        $this->get(route('checkout.success'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Check your email')
            ->assertDontSee('04-00-75')
            ->assertDontSee('94753016');
    }

    public function test_payment_link_redirects_to_fena(): void
    {
        Mail::fake();
        $this->mock(FenaOpenBankingService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldReceive('createPaymentLink')->once()->andReturn('https://pay.fena.test/checkout');
        });
        $this->seed();

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());

        $this->post(route('cart.store', $product), ['quantity' => 1]);
        $this->post(route('checkout.store'), $this->checkoutPayload($shippingKey));

        $order = Order::query()->where('email', 'checkout.test@example.com')->latest('id')->firstOrFail();

        $this->post(route('checkout.pay.start', [
            'order' => $order->order_number,
            'token' => $order->payment_token,
        ]))->assertRedirect('https://pay.fena.test/checkout');

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_fena_webhook_marks_order_paid_from_signed_jwt(): void
    {
        config([
            'fena.integration_id' => '1536bc14-9273-460e-9711-7e96733616fe',
            'fena.integration_secret' => 'f9fd95d5-2acb-4643-b3fb-b16999f37175',
            'fena.bank_account_id' => 'bank-account-1',
        ]);

        $order = Order::query()->create([
            'email' => 'fena.webhook@example.com',
            'customer_name' => 'Fena Tester',
            'status' => 'pending',
            'payment_method' => 'open_banking',
            'subtotal' => 10,
            'total' => 10,
        ]);

        $token = $this->fenaJwt([
            'id' => 'pay_123',
            'orderID' => $order->order_number,
            'requestAmount' => '10.00',
            'netAmount' => '10.00',
            'terminal' => '1536bc14-9273-460e-9711-7e96733616fe',
        ]);

        $this->post(route('fena.webhook'), ['token' => $token])
            ->assertOk()
            ->assertSee('ok');

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertSame('pay_123', $order->fena_payment_id);
        $this->assertNotNull($order->paid_at);
    }

    public function test_fena_webhook_rejects_bad_signature(): void
    {
        config([
            'fena.integration_id' => '1536bc14-9273-460e-9711-7e96733616fe',
            'fena.integration_secret' => 'f9fd95d5-2acb-4643-b3fb-b16999f37175',
            'fena.bank_account_id' => 'bank-account-1',
        ]);

        $order = Order::query()->create([
            'email' => 'fena.bad@example.com',
            'customer_name' => 'Fena Tester',
            'status' => 'pending',
            'payment_method' => 'open_banking',
            'total' => 10,
        ]);

        $token = $this->fenaJwt([
            'id' => 'pay_bad',
            'orderID' => $order->order_number,
            'requestAmount' => '10.00',
            'netAmount' => '10.00',
            'terminal' => '1536bc14-9273-460e-9711-7e96733616fe',
        ], 'wrong-secret');

        $this->post(route('fena.webhook'), ['token' => $token])
            ->assertStatus(400);

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_fena_return_marks_paid_when_status_endpoint_says_completed(): void
    {
        config([
            'fena.integration_id' => '1536bc14-9273-460e-9711-7e96733616fe',
            'fena.integration_secret' => 'f9fd95d5-2acb-4643-b3fb-b16999f37175',
            'fena.bank_account_id' => 'bank-account-1',
        ]);

        $order = Order::query()->create([
            'email' => 'fena.return@example.com',
            'customer_name' => 'Fena Tester',
            'status' => 'pending',
            'payment_method' => 'open_banking',
            'fena_hashed_id' => 'hashed-abc',
            'total' => 12.50,
        ]);

        Http::fake([
            'https://epos.api.prod-gcp.fena.co/public/payment-flow/payment/hashed-abc' => Http::response([
                'status' => 'Completed',
                'id' => 'pay_live',
            ], 200),
        ]);

        $this->get(route('checkout.fena', $order))
            ->assertOk()
            ->assertSee('Payment received')
            ->assertSee($order->order_number);

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertSame('pay_live', $order->fena_payment_id);
    }

    public function test_robots_disallow_fena(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /fena/');
    }

    protected function mockFenaConfigured(): void
    {
        $this->mock(FenaOpenBankingService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
        });
    }

    protected function checkoutPayload(string $shippingKey): array
    {
        return [
            'customer_name' => 'Test Customer',
            'email' => 'checkout.test@example.com',
            'phone' => '07700900123',
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_method' => $shippingKey,
            'research_confirm' => '1',
            'notes' => 'Fena checkout test',
        ];
    }

    protected function fenaJwt(array $claims, ?string $secret = null): string
    {
        $secret ??= (string) config('fena.integration_secret');
        $header = $this->b64url(json_encode(['typ' => 'JWT', 'alg' => 'HS512']));
        $payload = $this->b64url(json_encode($claims));
        $signature = $this->b64url(hash_hmac('sha512', $header.'.'.$payload, $secret, true));

        return $header.'.'.$payload.'.'.$signature;
    }

    protected function b64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
