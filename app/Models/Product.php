<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'external_variant_id',
        'summary',
        'description',
        'price',
        'supplier_unit_cost',
        'stock',
        'allow_out_of_stock',
        'image_url',
        'image_alt',
        'is_bestseller',
        'is_featured',
        'is_listed',
        'seo_title',
        'seo_description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'supplier_unit_cost' => 'decimal:2',
            'stock' => 'integer',
            'allow_out_of_stock' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_featured' => 'boolean',
            'is_listed' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function formattedPrice(): string
    {
        return '£'.number_format((float) $this->price, 2);
    }

    public function tracksStock(): bool
    {
        return $this->stock !== null;
    }

    public function canOrder(int $quantity): bool
    {
        if ($quantity < 1) {
            return false;
        }

        if (! $this->tracksStock() || $this->allow_out_of_stock) {
            return true;
        }

        return $this->stock >= $quantity;
    }

    public function basketName(): string
    {
        if ($this->is_listed) {
            return $this->name;
        }

        return $this->discreetLabel();
    }

    public function discreetLabel(?int $size = null): string
    {
        $code = $this->kitCode();
        $size ??= $this->kitSize();

        return $code && $size ? 'Apex Kit '.$code.'('.$size.')' : $this->name;
    }

    public function kitCode(): ?string
    {
        $slug = $this->familySlug();

        return match (true) {
            str_contains($slug, 'wolverineklik') => 'W',
            str_contains($slug, 'klikjaro') => 'K',
            str_contains($slug, 'klik-ghk') => 'G',
            str_contains($slug, 'retaklik-2-0') => 'R2',
            str_contains($slug, 'retaklik') => 'R',
            default => null,
        };
    }

    public function kitSize(): ?int
    {
        return $this->strengthMilligrams() ?? match ($this->slug) {
            'retaklik-research-kit' => 40,
            'klikjaro-research-kit' => 60,
            'retaklik-2-0-research-kit' => 45,
            'wolverineklik-research-kit' => 40,
            'klik-ghk-research-kit' => 100,
            default => null,
        };
    }

    public function familySlug(): string
    {
        return (string) preg_replace('/-\d+mg$/', '', $this->slug);
    }

    public function familyTitle(): string
    {
        $name = preg_replace('/[\s\x{2010}-\x{2015}\-]*\d+\s*mg\b/iu', '', $this->name) ?? $this->name;
        $name = preg_replace('/[\s\x{2010}-\x{2015}\-\x{FFFD}]+$/u', '', $name) ?? $name;

        return trim($name);
    }

    public function strengthMilligrams(): ?int
    {
        if (preg_match('/(?:^|[\s\x{2010}-\x{2015}\-])(\d+)\s*mg\b/iu', $this->name, $match)) {
            return (int) $match[1];
        }

        if (preg_match('/-(\d+)mg$/', $this->slug, $match)) {
            return (int) $match[1];
        }

        return null;
    }

    public function familyProducts()
    {
        $family = $this->familySlug();

        $products = static::query()
            ->where('is_listed', true)
            ->where(function ($query) use ($family) {
                $query->where('slug', $family)
                    ->orWhere('slug', 'like', $family.'-%mg');
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->filter(fn (self $product) => $product->familySlug() === $family)
            ->values();

        return $products
            ->sortBy(function (self $product) use ($products) {
                $label = $product->strengthLabel($products);
                if (is_string($label) && preg_match('/(\d+)/', $label, $match)) {
                    return (int) $match[1];
                }

                return 1000 + $product->sort_order;
            })
            ->values();
    }

    public static function catalogueCards($products)
    {
        return collect($products)
            ->groupBy(fn (self $product) => $product->familySlug())
            ->map(function ($family) {
                $sorted = $family->sortBy([
                    ['sort_order', 'asc'],
                    ['name', 'asc'],
                ])->values();

                $representative = $sorted->first(fn (self $product) => $product->slug === $product->familySlug())
                    ?? $sorted->first();

                $representative->setAttribute('listing_has_variants', $sorted->count() > 1);
                $representative->setAttribute('listing_from_price', $sorted->min('price'));

                return $representative;
            })
            ->sortBy([
                ['sort_order', 'asc'],
                ['name', 'asc'],
            ])
            ->values();
    }

    public function listingTitle(): string
    {
        return $this->familyTitle();
    }

    public function listingPriceLabel(): string
    {
        if ($this->getAttribute('listing_has_variants')) {
            return 'From £'.number_format((float) $this->getAttribute('listing_from_price'), 2);
        }

        return $this->formattedPrice();
    }

    public function toVariantOption($family = null): array
    {
        $family ??= $this->familyProducts();

        return [
            'slug' => $this->slug,
            'url' => route('products.show', $this),
            'cartUrl' => route('cart.store', $this),
            'label' => $this->strengthLabel($family) ?? $this->name,
            'price' => $this->formattedPrice(),
            'title' => $this->seo_title ?: ($this->name.' | Northline'),
            'description' => $this->seo_description ?: $this->summary,
            'image' => $this->imageSrc(),
            'imageAlt' => $this->image_alt ?: $this->name,
            'isBestseller' => (bool) $this->is_bestseller,
        ];
    }

    public function strengthLabel($family = null): ?string
    {
        $milligrams = $this->strengthMilligrams();
        if ($milligrams) {
            return $milligrams.'mg';
        }

        return null;
    }

    /**
     * Absolute URL for the product image (works with relative /images/... paths).
     */
    public function imageSrc(): ?string
    {
        if (blank($this->image_url)) {
            return null;
        }

        if (str_starts_with($this->image_url, 'http://') || str_starts_with($this->image_url, 'https://')) {
            return $this->image_url;
        }

        return asset(ltrim($this->image_url, '/'));
    }

    public function categoryBadge(): string
    {
        return $this->category?->name ?? 'Catalogue';
    }
}
