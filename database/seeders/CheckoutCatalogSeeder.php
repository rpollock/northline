<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CheckoutCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = json_decode(
            File::get(database_path('data/evora-checkout-catalog.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $categories = [];
        foreach ($catalog['categories'] as $categoryData) {
            $categories[$categoryData['slug']] = Category::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        $categoryId = $categories['checkout-catalogue']->id;

        foreach ($catalog['products'] as $productData) {
            Product::query()->updateOrCreate(
                ['external_variant_id' => $productData['external_variant_id']],
                [
                    'category_id' => $categoryId,
                    'name' => $productData['name'],
                    'slug' => $productData['slug'],
                    'summary' => 'Transferred from the Evora Pharma basket.',
                    'description' => '<p>'.e($productData['name']).' transferred from the Evora Pharma basket for checkout.</p>',
                    'price' => $productData['price'],
                    'image_alt' => $productData['image_alt'] ?? $productData['name'],
                    'is_bestseller' => false,
                    'is_featured' => false,
                    'is_listed' => false,
                    'sort_order' => $productData['sort_order'] ?? 0,
                ]
            );
        }
    }
}
