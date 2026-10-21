<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'cover_image_url',
        'cover_image_alt',
        'author_name',
        'is_published',
        'is_featured',
        'published_at',
        'seo_title',
        'seo_description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function formattedDate(): string
    {
        return optional($this->published_at)->format('d M Y') ?? '';
    }

    public function coverImageSrc(): ?string
    {
        if (blank($this->cover_image_url)) {
            return null;
        }

        if (str_starts_with($this->cover_image_url, 'http://') || str_starts_with($this->cover_image_url, 'https://')) {
            return $this->cover_image_url;
        }

        return asset(ltrim($this->cover_image_url, '/'));
    }
}
