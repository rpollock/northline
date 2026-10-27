<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\RoyalMail\RoyalMailShippingService;
use App\Services\StripeCheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;
use Tests\TestCase;

class BasketHandoffTest extends TestCase
{
    use RefreshDatabase;

    public function test_evora_variant_ids_create_a_server_priced_checkout_basket(): void
    {
        $this->seed();
        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();

        $response = $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    [
                        'external_variant_id' => $product->external_variant_id,
                        'quantity' => 2,
                        'price' => '0.01',
                    ],
                ]),
            ]);

        $response->assertRedirect();
        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Apex Kit R(20)')
            ->assertDontSee($product->name)
            ->assertSee('£'.number_format((float) $product->price * 2, 2))
            ->assertDontSee('£0.01');

        $cart = Cart::query()->whereHas('items')->latest('id')->firstOrFail();
        $this->assertNull($cart->handoff_token_hash);
        $this->assertSame(2, $cart->items()->firstOrFail()->quantity);
        $this->assertSame($product->price, $cart->items()->firstOrFail()->unit_price);
    }

    public function test_back_returns_to_the_shop_page_the_customer_left(): void
    {
        $this->seed();
        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();

        $response = $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
                'return_to' => 'http://127.0.0.1:8000/cart',
            ]);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('http://127.0.0.1:8000/cart', false)
            ->assertDontSee('https://evil.test', false);
    }

    public function test_back_ignores_a_return_address_outside_the_shop(): void
    {
        $this->seed();
        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();

        $response = $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
                'return_to' => 'https://evil.test/cart',
            ]);

        $this->followRedirects($response)
            ->assertOk()
            ->assertDontSee('https://evil.test', false);
    }

    public function test_each_research_kit_has_its_own_basket_code(): void
    {
        $this->seed();

        $this->assertSame('Apex Kit R(40)', Product::query()->where('slug', 'retaklik-research-kit')->firstOrFail()->basketName());
        $this->assertSame('Apex Kit K(40)', Product::query()->where('slug', 'klikjaro-research-kit-40mg')->firstOrFail()->basketName());
        $this->assertSame('Apex Kit W(40)', Product::query()->where('slug', 'wolverineklik-research-kit')->firstOrFail()->basketName());
        $this->assertSame('Apex Kit G(100)', Product::query()->where('slug', 'klik-ghk-research-kit')->firstOrFail()->basketName());
        $this->assertSame('Apex Kit R2(45)', Product::query()->where('slug', 'retaklik-2-0-research-kit')->firstOrFail()->basketName());

        $wolverine = new \App\Models\OrderItem([
            'product_slug' => 'wolverineklik-research-kit',
            'product_name' => 'Apex Kit R(40)',
        ]);
        $this->assertSame('Apex Kit W(40)', $wolverine->product_name);
    }

    public function test_out_of_stock_retaklik_20_cannot_be_transferred(): void
    {
        $this->seed();
        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();
        $product->update(['stock' => 0, 'allow_out_of_stock' => false]);
        $before = Cart::query()->count();

        $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
            ])
            ->assertSessionHasErrors('items');

        $this->assertSame($before, Cart::query()->count());
    }

    public function test_unknown_products_are_rejected(): void
    {
        $this->seed();

        $this->post(route('checkout.handoff.store'), [
            'items' => json_encode([
                ['external_variant_id' => '99999999999999', 'quantity' => 1],
            ]),
        ])->assertSessionHasErrors('items');
    }

    public function test_handoff_from_the_forge_storefront_is_accepted(): void
    {
        $this->seed();
        $product = Product::query()->whereNotNull('external_variant_id')->firstOrFail();

        $this->withHeader('Origin', 'https://evorapharma.on-forge.com')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
            ])
            ->assertRedirect();
    }

    public function test_handoff_from_another_site_is_rejected(): void
    {
        $this->seed();
        $product = Product::query()->whereNotNull('external_variant_id')->firstOrFail();

        $this->withHeader('Origin', 'https://example.test')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
            ])
            ->assertForbidden();
    }

    public function test_a_signed_in_empty_account_basket_does_not_hide_the_transfer(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();

        $this->actingAs($user)->get(route('cart.show'));
        $this->assertTrue(
            Cart::query()->where('user_id', $user->id)->where('status', 'active')->whereDoesntHave('items')->exists()
        );

        $response = $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
            ]);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Apex Kit R(20)')
            ->assertDontSee('Your basket is empty');
    }

    public function test_coming_back_from_an_unpaid_card_payment_keeps_the_basket(): void
    {
        $this->seed();
        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();

        $response = $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
            ]);
        $this->followRedirects($response)->assertOk()->assertSee('Apex Kit R(20)');

        $paidFor = Cart::query()->whereHas('items')->latest('id')->firstOrFail();
        $paidFor->update(['status' => 'converted']);
        Order::query()->create([
            'cart_id' => $paidFor->id,
            'email' => 'buyer@example.com',
            'customer_name' => 'Test Buyer',
            'status' => 'pending',
            'payment_method' => 'stripe',
            'subtotal' => $product->price,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total' => $product->price,
        ]);

        $this->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Apex Kit R(20)')
            ->assertDontSee('Your basket is empty');

        $this->assertSame('active', $paidFor->fresh()->status);
    }

    public function test_pay_now_leaves_the_basket_in_place_until_stripe_is_paid(): void
    {
        Mail::fake();
        $this->seed();
        $product = Product::query()->where('external_variant_id', '58295343743311')->firstOrFail();
        $shippingKey = array_key_first(app(RoyalMailShippingService::class)->services());

        $this->app->instance(StripeCheckoutService::class, new FakeStripeCheckout);

        $response = $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->post(route('checkout.handoff.store'), [
                'items' => json_encode([
                    ['external_variant_id' => $product->external_variant_id, 'quantity' => 1],
                ]),
            ]);
        $this->followRedirects($response)->assertOk()->assertSee('Pay now');

        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Customer',
            'email' => 'checkout.test@example.com',
            'shipping_line1' => '1 Example Street',
            'shipping_city' => 'London',
            'shipping_postcode' => 'EC1A 1BB',
            'shipping_method' => $shippingKey,
            'research_confirm' => '1',
        ])->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_basket');

        $cart = Cart::query()->whereHas('items')->latest('id')->firstOrFail();
        $this->assertSame('active', $cart->status);

        $this->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Apex Kit R(20)')
            ->assertDontSee('Your basket is empty');
    }

    public function test_transferred_products_stay_off_the_shop(): void
    {
        $this->seed();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertDontSee('Retaklik');

        $hidden = Product::query()->where('is_listed', false)->firstOrFail();
        $this->get(route('products.show', $hidden))->assertNotFound();
    }
}

class FakeStripeCheckout extends StripeCheckoutService
{
    public function isConfigured(): bool
    {
        return true;
    }

    public function createSession(Order $order): Session
    {
        return Session::constructFrom([
            'id' => 'cs_test_basket',
            'url' => 'https://checkout.stripe.com/c/pay/cs_test_basket',
        ]);
    }

    public function expire(Order $order): void {}
}
