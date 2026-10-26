<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AbandonedCartEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_typing_an_email_at_checkout_is_saved_for_the_shop_basket(): void
    {
        $category = Category::query()->create([
            'name' => 'Weight Management',
            'slug' => 'weight-management',
            'sort_order' => 1,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Retaklik Research Kit',
            'slug' => 'retaklik-research-kit',
            'price' => 109.99,
            'is_listed' => false,
        ]);
        $cart = Cart::query()->create([
            'status' => 'active',
            'catalogue_cart_token' => str_repeat('b', 48),
        ]);
        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 109.99,
        ]);

        config(['services.catalogue.url' => 'https://evorapharma.test']);
        Http::fake(['https://evorapharma.test/*' => Http::response(['ok' => true])]);

        $this->withSession(['cart_id' => $cart->id])
            ->postJson(route('checkout.discount'), ['email' => 'buyer@example.com'])
            ->assertOk();

        $this->assertSame('buyer@example.com', $cart->fresh()->email);
        Http::assertSent(function ($request) {
            return $request->url() === 'https://evorapharma.test/api/carts/email'
                && $request['email'] === 'buyer@example.com'
                && $request['token'] === str_repeat('b', 48);
        });
    }
}
