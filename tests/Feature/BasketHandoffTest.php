<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
