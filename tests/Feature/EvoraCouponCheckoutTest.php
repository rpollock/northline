<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Services\RoyalMail\RoyalMailShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EvoraCouponCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_applies_a_coupon_quoted_by_evora(): void
    {
        Mail::fake();
        $this->seed();
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
        Http::fake([
            'https://catalogue.test/api/coupons/quote' => Http::response([
                'status' => 'applied',
                'discount' => 1,
                'code' => 'SAVE10',
                'message' => null,
            ]),
            'https://catalogue.test/api/coupons/redeem' => Http::response(['ok' => true]),
        ]);

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());

        $this->post(route('cart.store', $product), ['quantity' => 1]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Customer',
            'email' => 'coupon.test@example.com',
            'phone' => '07700900123',
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_method' => $shippingKey,
            'discount_code' => 'SAVE10',
            'research_confirm' => '1',
        ])->assertRedirect();

        $order = Order::query()->where('email', 'coupon.test@example.com')->first();
        $this->assertNotNull($order);
        $this->assertSame('SAVE10', $order->discount_code);
        $this->assertSame(1.0, (float) $order->discount_amount);

        Http::assertSent(fn ($request) => $request->url() === 'https://catalogue.test/api/coupons/redeem'
            && $request['code'] === 'SAVE10'
            && $request['order_number'] === $order->order_number);
    }

    public function test_checkout_quote_shows_the_discounted_total(): void
    {
        $this->seed();
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
            Http::fake([
            'https://catalogue.test/api/coupons/quote' => Http::response([
                'status' => 'applied',
                'discount' => 1,
                'code' => 'SAVE10',
                'message' => null,
            ]),
        ]);

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());
        $this->post(route('cart.store', $product), ['quantity' => 1]);

        $subtotal = round((float) $product->price, 2);
        $goods = max(0, round($subtotal - 1, 2));
        $shipping = app(RoyalMailShippingService::class)->priceFor($shippingKey, $goods);

        $this->postJson(route('checkout.discount'), [
            'discount_code' => 'SAVE10',
            'shipping_method' => $shippingKey,
        ])->assertOk()
            ->assertJsonPath('applied', true)
            ->assertJsonPath('discount', 1)
            ->assertJsonPath('total', round($goods + $shipping, 2));
    }

    public function test_checkout_rejects_an_evora_coupon_that_does_not_apply(): void
    {
        Mail::fake();
        $this->seed();
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
        Http::fake([
            'https://catalogue.test/api/coupons/quote' => Http::response([
                'status' => 'rejected',
                'discount' => 0,
                'code' => 'OLD',
                'message' => 'That discount code has expired.',
            ]),
        ]);

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());
        $this->post(route('cart.store', $product), ['quantity' => 1]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Customer',
            'email' => 'coupon.test@example.com',
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_method' => $shippingKey,
            'discount_code' => 'OLD',
            'research_confirm' => '1',
        ])->assertSessionHasErrors('discount_code');

        $this->assertDatabaseMissing('orders', ['email' => 'coupon.test@example.com']);
    }
}
