<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductStrengthOptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_vitamin_c_page_shows_strength_options(): void
    {
        $this->seed();

        $product = Product::query()->where('slug', 'vitamin-c')->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Strength')
            ->assertSee('data-ap-pdp-variant', false)
            ->assertSee('500mg')
            ->assertSee('1000mg')
            ->assertSee('Vitamin C</h1>', false)
            ->assertSee('vitamin-c-1000mg', false);

        $this->get(route('products.show', 'vitamin-c-1000mg'))
            ->assertOk()
            ->assertSee('Vitamin C</h1>', false)
            ->assertSee('£11.99')
            ->assertSee('data-ap-pdp-variant', false);
    }

    public function test_magnesium_page_groups_strengths(): void
    {
        $this->seed();

        $this->get(route('products.show', 'magnesium-glycinate-400mg'))
            ->assertOk()
            ->assertSee('200mg')
            ->assertSee('400mg')
            ->assertSee('data-ap-pdp-variants', false);
    }

    public function test_single_product_hides_picker(): void
    {
        $this->seed();

        $this->get(route('products.show', 'omega-3'))
            ->assertOk()
            ->assertDontSee('ap-variant-list', false)
            ->assertDontSee('data-ap-pdp-variant', false);
    }

    public function test_catalogue_shows_one_card_per_family(): void
    {
        $this->seed();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Vitamin C')
            ->assertSee('Magnesium Glycinate')
            ->assertSee('From £7.49')
            ->assertSee('From £12.99')
            ->assertDontSee('Vitamin C 1000mg')
            ->assertDontSee('Magnesium Glycinate 400mg')
            ->assertDontSee(route('products.show', 'vitamin-c-1000mg'), false)
            ->assertDontSee(route('products.show', 'magnesium-glycinate-400mg'), false);
    }

    public function test_related_products_are_grouped(): void
    {
        $this->seed();

        $this->get(route('products.show', 'magnesium-glycinate'))
            ->assertOk()
            ->assertDontSee('Zinc 15mg')
            ->assertSee('Zinc');
    }
}
