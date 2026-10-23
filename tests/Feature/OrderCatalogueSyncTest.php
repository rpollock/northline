<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Services\RoyalMail\RoyalMailShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderCatalogueSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_sends_the_order_to_evora(): void
    {
        Mail::fake();
        $this->seed();
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
        Http::fake([
            'https://catalogue.test/api/orders' => Http::response(['ok' => true]),
        ]);

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());

        $this->post(route('cart.store', $product), ['quantity' => 1]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Customer',
            'email' => 'sync.test@example.com',
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_method' => $shippingKey,
            'research_confirm' => '1',
        ])->assertRedirect();

        $order = Order::query()->where('email', 'sync.test@example.com')->firstOrFail();

        Http::assertSent(function ($request) use ($order) {
            return $request->url() === 'https://catalogue.test/api/orders'
                && $request->hasHeader('Authorization', 'Bearer coupon-token')
                && $request['order_number'] === $order->order_number
                && $request['status'] === 'pending'
                && collect($request['items'])->contains(fn ($item) => $item['product_slug'] === 'vitamin-c');
        });
    }

    public function test_existing_orders_can_be_copied_in_one_pass(): void
    {
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
        Http::fake([
            'https://catalogue.test/api/orders' => Http::response(['ok' => true]),
        ]);

        $order = Order::query()->create([
            'order_number' => 'AP-ALREADY1',
            'email' => 'buyer@example.com',
            'customer_name' => 'Already Placed',
            'status' => 'paid',
            'subtotal' => 20,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total' => 20,
        ]);

        $this->artisan('orders:push-to-catalogue')->assertSuccessful();

        Http::assertSent(fn ($request) => $request->url() === 'https://catalogue.test/api/orders'
            && $request['order_number'] === $order->order_number
            && $request['status'] === 'paid');
    }

    public function test_orders_copy_without_a_shared_token(): void
    {
        config([
            'services.catalogue.url' => '',
            'services.catalogue.coupon_token' => '',
        ]);
        Http::fake([
            'https://catalogue.test/api/orders' => Http::response(['ok' => true]),
        ]);

        $order = Order::query()->create([
            'order_number' => 'AP-NOTOKEN1',
            'email' => 'buyer@example.com',
            'customer_name' => 'No Token',
            'status' => 'paid',
            'subtotal' => 20,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total' => 20,
        ]);

        config(['services.catalogue.url' => 'https://catalogue.test']);

        $this->assertTrue(app(\App\Services\EvoraOrderClient::class)->push($order));

        Http::assertSent(fn ($request) => $request->url() === 'https://catalogue.test/api/orders'
            && ! $request->hasHeader('Authorization')
            && $request['order_number'] === 'AP-NOTOKEN1');
    }
}
