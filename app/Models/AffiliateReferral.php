<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffiliateReferral extends Model
{
    protected $fillable = [
        'affiliate_id',
        'order_id',
        'shopify_order_id',
        'shopify_order_name',
        'customer_name',
        'customer_email',
        'source',
        'order_total',
        'commission_amount',
        'status',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'order_total' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'occurred_at' => 'datetime',
        ];
    }

    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function maskedEmail(): string
    {
        $email = (string) $this->customer_email;
        $parts = explode('@', $email, 2);

        if (count($parts) !== 2) {
            return '***';
        }

        [$local, $domain] = $parts;
        $len = strlen($local);

        if ($len <= 2) {
            $masked = substr($local, 0, 1).'*';
        } else {
            $masked = substr($local, 0, 1).str_repeat('*', max(1, $len - 2)).substr($local, -1);
        }

        return $masked.'@'.$domain;
    }
}
