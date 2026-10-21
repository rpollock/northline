<?php

namespace Database\Seeders;

use App\Models\NewsArticle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class NewsArticleSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/news.json');

        if (! File::exists($path)) {
            return;
        }

        $articles = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);

        // Drop old placeholder Apex demo posts that are not in the Northline export.
        $keepSlugs = collect($articles)->pluck('slug')->all();
        NewsArticle::query()->whereNotIn('slug', $keepSlugs)->delete();

        foreach ($articles as $data) {
            NewsArticle::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'] ?? null,
                    'body' => $data['body'] ?? '',
                    'cover_image_url' => $data['cover_image_url'] ?? null,
                    'cover_image_alt' => $data['cover_image_alt'] ?? null,
                    'author_name' => $data['author_name'] ?? 'Northline',
                    'is_published' => (bool) ($data['is_published'] ?? true),
                    'is_featured' => (bool) ($data['is_featured'] ?? false),
                    'published_at' => $data['published_at'] ?? now(),
                    'seo_title' => $data['seo_title'] ?? ($data['title'].' | Northline'),
                    'seo_description' => $data['seo_description'] ?? ($data['excerpt'] ?? null),
                    'sort_order' => (int) ($data['sort_order'] ?? 0),
                ]
            );
        }
    }
}
