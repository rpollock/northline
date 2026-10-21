<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\ProductCsvImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCsvImporterTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_import_creates_visible_and_hidden_products(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'products-');
        file_put_contents($path, implode("\n", [
            'name,slug,category,price,external_variant_id,is_listed',
            'Hidden product,hidden-product,Imported,24.99,12345678901234,false',
            'Visible product,visible-product,Imported,29.99,12345678901235,true',
        ]));

        $result = app(ProductCsvImporter::class)->import($path);
        @unlink($path);

        $this->assertSame(2, $result['created']);
        $hidden = Product::query()->where('slug', 'hidden-product')->firstOrFail();
        $this->assertFalse($hidden->is_listed);
        $this->get(route('products.show', $hidden))->assertNotFound();
        $this->get(route('products.index'))
            ->assertDontSee('Hidden product')
            ->assertSee('Visible product');
    }

    public function test_csv_import_updates_by_shopify_variant_id(): void
    {
        $this->seed();
        $product = Product::query()->whereNotNull('external_variant_id')->firstOrFail();
        $path = tempnam(sys_get_temp_dir(), 'products-');
        file_put_contents($path, implode("\n", [
            'name,slug,category,price,external_variant_id,is_listed',
            "Updated name,updated-name,Imported,77.50,{$product->external_variant_id},false",
        ]));

        $result = app(ProductCsvImporter::class)->import($path);
        @unlink($path);

        $this->assertSame(1, $result['updated']);
        $this->assertSame('77.50', $product->refresh()->price);
        $this->assertFalse($product->is_listed);
    }
}
