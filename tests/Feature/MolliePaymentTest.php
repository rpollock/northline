<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Services\MolliePaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MolliePaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_is_created_and_verified_from_mollie_before_marking_order_paid(): void
    {
        config(['mollie.api_key' => 'test_example', 'mollie.currency' => 'GBP']);

        $order = Order::query()->create([
            'email' => 'buyer@example.com',
            'customer_name' => 'Test Buyer',
            'status' => 'pending',
            'subtotal' => 109.99,
            'discount_amount' => 0,
            'shipping_amount' => 8.99,
            'total' => 118.98,
        ]);

        Http::fake([
            'https://api.mollie.com/v2/payments' => Http::response([
                'id' => 'tr_test123',
                'status' => 'open',
                '_links' => ['checkout' => ['href' => 'https://www.mollie.com/checkout/test123']],
            ], 201),
            'https://api.mollie.com/v2/payments/tr_test123' => Http::response([
                'id' => 'tr_test123',
                'status' => 'paid',
                'amount' => ['currency' => 'GBP', 'value' => '118.98'],
                'metadata' => ['order_id' => (string) $order->id, 'order_number' => $order->order_number],
            ]),
        ]);

        $checkoutUrl = app(MolliePaymentService::class)->createPayment($order);
        $this->assertSame('https://www.mollie.com/checkout/test123', $checkoutUrl);

        $this->post(route('mollie.webhook'), ['id' => 'tr_test123'])->assertOk();

        $order->refresh();
        $this->assertTrue($order->isPaid());
        $this->assertSame('mollie', $order->payment_method);
        $this->assertSame('paid', $order->mollie_payment_status);
    }

    public function test_mollie_amount_mismatch_does_not_mark_order_paid(): void
    {
        config(['mollie.api_key' => 'test_example', 'mollie.currency' => 'GBP']);

        $order = Order::query()->create([
            'email' => 'buyer@example.com',
            'customer_name' => 'Test Buyer',
            'status' => 'pending',
            'subtotal' => 109.99,
            'total' => 109.99,
            'payment_method' => 'mollie',
            'mollie_payment_id' => 'tr_test456',
        ]);

        Http::fake([
            'https://api.mollie.com/v2/payments/tr_test456' => Http::response([
                'id' => 'tr_test456',
                'status' => 'paid',
                'amount' => ['currency' => 'GBP', 'value' => '0.01'],
                'metadata' => ['order_id' => (string) $order->id],
            ]),
        ]);

        $this->post(route('mollie.webhook'), ['id' => 'tr_test456'])->assertStatus(503);

        $this->assertFalse($order->fresh()->isPaid());
    }

    public function test_checkout_sends_handed_off_basket_straight_to_mollie(): void
    {
        $this->seed();
        config(['mollie.api_key' => 'test_example', 'mollie.currency' => 'GBP']);

        Http::fake([
            'https://api.mollie.com/v2/payments' => Http::response([
                'id' => 'tr_checkout1',
                'status' => 'open',
                '_links' => ['checkout' => ['href' => 'https://www.mollie.com/checkout/checkout1']],
            ], 201),
        ]);

        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();

        $handoff = $this->post(route('checkout.handoff.store'), [
            'items' => json_encode([['external_variant_id' => $product->external_variant_id, 'quantity' => 2]]),
        ]);
        $this->get($handoff->headers->get('Location'))->assertRedirect(route('checkout.show'));

        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'shipping_line1' => '1 Test Street',
            'shipping_city' => 'Leeds',
            'shipping_postcode' => 'LS1 1AA',
            'shipping_method' => 'special_delivery',
            'research_confirm' => '1',
        ])->assertRedirect('https://www.mollie.com/checkout/checkout1');

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertSame('mollie', $order->payment_method);
        $this->assertSame('tr_checkout1', $order->mollie_payment_id);
        $this->assertFalse($order->isPaid());

        Http::assertSent(fn ($request) => $request->url() === 'https://api.mollie.com/v2/payments'
            && $request['amount']['value'] === number_format((float) $order->total, 2, '.', ''));
    }
}
