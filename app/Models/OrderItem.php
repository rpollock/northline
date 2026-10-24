<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_slug',
        'quantity',
        'unit_price',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getProductNameAttribute(?string $value): string
    {
        $value = (string) $value;
        $slug = (string) ($this->attributes['product_slug'] ?? '');
        if ($slug === '') {
            return $value;
        }

        $size = null;
        if (preg_match('/\((\d+)\)/', $value, $match)) {
            $size = (int) $match[1];
        }

        return (new Product([
            'slug' => $slug,
            'name' => $value,
            'is_listed' => false,
        ]))->discreetLabel($size);
    }
}
