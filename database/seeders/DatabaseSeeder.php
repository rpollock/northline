<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = json_decode(
            File::get(database_path('data/catalog.json')),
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

        foreach ($catalog['products'] as $productData) {
            $categorySlug = $productData['category_slug'];
            unset($productData['category_slug']);

            $summary = strip_tags($productData['description'] ?? '');
            $summary = preg_replace('/\s+/', ' ', $summary ?? '') ?? '';
            $summary = trim($summary);
            if (strlen($summary) > 180) {
                $summary = substr($summary, 0, 177).'...';
            }

            Product::query()->updateOrCreate(
                ['slug' => $productData['slug']],
                [
                    ...$productData,
                    'category_id' => $categories[$categorySlug]->id,
                    'summary' => $summary,
                ]
            );
        }

        $this->call(CommerceDemoSeeder::class);
        $this->call(CheckoutCatalogSeeder::class);
        $this->call(NewsArticleSeeder::class);
    }
}
