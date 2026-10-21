<?php

namespace App\Services;

use App\Models\Affiliate;
use App\Models\AffiliateReferral;
use App\Models\Order;
use Illuminate\Support\Facades\Cookie;

class AffiliateService
{
    public const COOKIE = 'evora_affiliate_ref';

    public function captureCode(?string $code): void
    {
        $code = $this->normalizeCode($code);
        if ($code === null) {
            return;
        }

        if (! Affiliate::query()->where('code', $code)->where('status', 'approved')->exists()) {
            return;
        }

        Cookie::queue(cookie(self::COOKIE, $code, 60 * 24 * 30));
    }

    public function codeFromRequest(?string $discountCode = null): ?string
    {
        $fromDiscount = $this->normalizeCode($discountCode);
        if ($fromDiscount && $this->findApproved($fromDiscount)) {
            return $fromDiscount;
        }

        $fromCookie = $this->normalizeCode(request()->cookie(self::COOKIE));
        if ($fromCookie && $this->findApproved($fromCookie)) {
            return $fromCookie;
        }

        return null;
    }

    public function findApproved(?string $code): ?Affiliate
    {
        $code = $this->normalizeCode($code);
        if ($code === null) {
            return null;
        }

        return Affiliate::query()
            ->where('code', $code)
            ->where('status', 'approved')
            ->first();
    }

    public function attributeOrder(Order $order, ?string $explicitCode = null, string $source = 'coupon'): ?AffiliateReferral
    {
        if (! $order->isPaid()) {
            return null;
        }

        $code = $this->normalizeCode($explicitCode ?: $order->discount_code)
            ?: $this->normalizeCode(request()->cookie(self::COOKIE));

        $affiliate = $this->findApproved($code);
        if (! $affiliate) {
            return null;
        }

        $existing = AffiliateReferral::query()
            ->where('affiliate_id', $affiliate->id)
            ->where('order_id', $order->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $orderTotal = (float) $order->subtotal;
        $rate = (float) $affiliate->commission_rate;
        $commission = round($orderTotal * ($rate / 100), 2);

        return AffiliateReferral::query()->create([
            'affiliate_id' => $affiliate->id,
            'order_id' => $order->id,
            'customer_name' => $order->customer_name,
            'customer_email' => strtolower($order->email),
            'source' => $source,
            'order_total' => $orderTotal,
            'commission_amount' => $commission,
            'status' => 'pending',
            'occurred_at' => $order->paid_at ?? now(),
        ]);
    }

    public function attributeShopifyOrder(array $payload): ?AffiliateReferral
    {
        $shopifyId = isset($payload['id']) ? (string) $payload['id'] : null;
        if (! $shopifyId) {
            return null;
        }

        $codes = collect($payload['discount_codes'] ?? [])
            ->pluck('code')
            ->filter()
            ->map(fn ($c) => $this->normalizeCode($c))
            ->filter()
            ->values();

        $affiliate = null;
        $matchedCode = null;
        foreach ($codes as $code) {
            $affiliate = $this->findApproved($code);
            if ($affiliate) {
                $matchedCode = $code;
                break;
            }
        }

        if (! $affiliate) {
            return null;
        }

        $existing = AffiliateReferral::query()
            ->where('affiliate_id', $affiliate->id)
            ->where('shopify_order_id', $shopifyId)
            ->first();

        if ($existing) {
            return $existing;
        }

        $orderTotal = (float) ($payload['subtotal_price'] ?? $payload['total_price'] ?? 0);
        $rate = (float) $affiliate->commission_rate;
        $commission = round($orderTotal * ($rate / 100), 2);
        $email = strtolower((string) ($payload['email'] ?? $payload['contact_email'] ?? 'unknown@unknown'));

        return AffiliateReferral::query()->create([
            'affiliate_id' => $affiliate->id,
            'shopify_order_id' => $shopifyId,
            'shopify_order_name' => $payload['name'] ?? null,
            'customer_name' => trim(($payload['customer']['first_name'] ?? '').' '.($payload['customer']['last_name'] ?? '')) ?: null,
            'customer_email' => $email,
            'source' => 'coupon',
            'order_total' => $orderTotal,
            'commission_amount' => $commission,
            'status' => 'pending',
            'occurred_at' => now(),
        ]);
    }

    public function approve(Affiliate $affiliate, ?string $code = null): Affiliate
    {
        if ($affiliate->status === 'approved' && filled($affiliate->code)) {
            return $affiliate;
        }

        $affiliate->code = $code ?: ($affiliate->code ?: Affiliate::generateUniqueCode($affiliate->name));
        $affiliate->status = 'approved';
        $affiliate->approved_at = now();
        $affiliate->commission_rate = $affiliate->commission_rate ?: config('affiliate.commission_rate');
        $affiliate->save();

        return $affiliate;
    }

    private function normalizeCode(?string $code): ?string
    {
        if (blank($code)) {
            return null;
        }

        return strtoupper(trim($code));
    }
}
