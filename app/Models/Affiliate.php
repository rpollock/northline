<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class Affiliate extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'instagram',
        'tiktok',
        'code',
        'commission_rate',
        'status',
        'approved_at',
        'notes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'commission_rate' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(AffiliateReferral::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function referralLink(): ?string
    {
        if (blank($this->code)) {
            return null;
        }

        $base = config('affiliate.storefront_url');

        return $base.'/discount/'.rawurlencode($this->code).'?redirect=/';
    }

    public function totalEarned(): float
    {
        return round((float) $this->referrals()
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->sum('commission_amount'), 2);
    }

    public function totalPaid(): float
    {
        return round((float) $this->referrals()
            ->where('status', 'paid')
            ->sum('commission_amount'), 2);
    }

    public function referralCount(): int
    {
        return $this->referrals()
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->count();
    }

    public static function generateUniqueCode(string $name): string
    {
        $base = strtoupper(preg_replace('/[^A-Z0-9]/', '', Str::upper(Str::slug($name, ''))) ?: 'EVORA');
        $base = Str::limit($base, 8, '');
        $code = $base.'15';
        $i = 1;

        while (static::query()->where('code', $code)->exists()) {
            $code = $base.$i.'15';
            $i++;
        }

        return $code;
    }

    public static function normalizeHandle(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $value = trim($value);
        $value = preg_replace('#^https?://(www\.)?(instagram|tiktok)\.com/#i', '', $value) ?? $value;
        $value = ltrim($value, '@/');

        return Str::limit($value, 80, '');
    }
}
