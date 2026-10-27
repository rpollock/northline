<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderRemovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_shop_can_cancel_an_order_and_the_copy_is_pushed(): void
    {
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
        Http::fake([
            'https://catalogue.test/*' => Http::response(['ok' => true]),
        ]);

        $order = $this->order('AP-CANCEL1', 'pending');

        $this->withToken('coupon-token')
            ->postJson(route('orders.api.cancel', 'AP-CANCEL1'))
            ->assertOk();

        $this->assertSame('cancelled', $order->fresh()->status);
        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && $request->url() === 'https://catalogue.test/api/orders'
            && $request['order_number'] === 'AP-CANCEL1'
            && $request['status'] === 'cancelled');
    }

    public function test_the_shop_can_delete_an_unpaid_order_without_telling_the_catalogue_again(): void
    {
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
        Http::fake();

        $this->order('AP-DROP1', 'pending');

        $this->withToken('coupon-token')
            ->deleteJson(route('orders.api.forget', 'AP-DROP1'))
            ->assertOk();

        $this->assertDatabaseMissing('orders', ['order_number' => 'AP-DROP1']);
        Http::assertNothingSent();
    }

    public function test_deleting_from_checkout_removes_the_shop_copy(): void
    {
        config([
            'services.catalogue.url' => 'https://catalogue.test',
            'services.catalogue.coupon_token' => 'coupon-token',
        ]);
        Http::fake([
            'https://catalogue.test/*' => Http::response(['ok' => true]),
        ]);

        $order = $this->order('AP-DROP2', 'pending');

        app(\App\Services\OrderLifecycle::class)->deleteUnpaid($order);

        $this->assertDatabaseMissing('orders', ['order_number' => 'AP-DROP2']);
        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && $request->url() === 'https://catalogue.test/api/orders/AP-DROP2');
    }

    public function test_paid_orders_are_not_deleted(): void
    {
        config(['services.catalogue.coupon_token' => 'coupon-token']);
        $order = $this->order('AP-PAID1', 'paid');
        $order->update(['paid_at' => now()]);

        $this->withToken('coupon-token')
            ->deleteJson(route('orders.api.forget', 'AP-PAID1'))
            ->assertStatus(422);

        $this->assertDatabaseHas('orders', ['order_number' => 'AP-PAID1']);
    }

    public function test_order_changes_require_the_shared_token(): void
    {
        config(['services.catalogue.coupon_token' => 'coupon-token']);
        $this->order('AP-LOCK1', 'pending');

        $this->postJson(route('orders.api.cancel', 'AP-LOCK1'))->assertUnauthorized();
        $this->assertSame('pending', Order::query()->where('order_number', 'AP-LOCK1')->value('status'));
    }

    private function order(string $number, string $status): Order
    {
        return Order::query()->create([
            'order_number' => $number,
            'email' => 'lab@example.com',
            'customer_name' => 'Lab Buyer',
            'status' => $status,
            'subtotal' => 10,
            'total' => 10,
        ]);
    }
}
