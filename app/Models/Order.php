<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'cart_id',
        'email',
        'customer_name',
        'phone',
        'status',
        'subtotal',
        'discount_amount',
        'total',
        'discount_code',
        'shipping_address',
        'billing_address',
        'notes',
        'payment_method',
        'payment_token',
        'stripe_checkout_session_id',
        'stripe_payment_intent_id',
        'fena_payment_id',
        'fena_hashed_id',
        'mollie_payment_id',
        'mollie_payment_status',
        'paid_at',
        'shipping_method',
        'shipping_method_label',
        'shipping_amount',
        'shipping_line1',
        'shipping_line2',
        'shipping_city',
        'shipping_county',
        'shipping_postcode',
        'shipping_country',
        'royal_mail_shipment_id',
        'royal_mail_tracking_number',
        'royal_mail_service_code',
        'royal_mail_label_path',
        'shipped_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            if (blank($order->order_number)) {
                $order->order_number = 'AP-'.strtoupper(Str::random(8));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function formattedShippingAddress(): string
    {
        return collect([
            $this->customer_name,
            $this->shipping_line1,
            $this->shipping_line2,
            $this->shipping_city,
            $this->shipping_county,
            $this->shipping_postcode,
            $this->shipping_country,
        ])->filter()->implode("\n");
    }

    public function isPaid(): bool
    {
        return in_array($this->status, ['paid', 'processing', 'shipped', 'completed'], true)
            || $this->paid_at !== null;
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'open_banking' => 'Pay by bank (Open Banking)',
            'mollie' => 'Mollie',
            'payment_link' => 'Payment link',
            'bank_transfer' => 'Bank transfer',
            'stripe' => 'Card (Stripe)',
            'dev' => 'Dev (unpaid provider)',
            default => $this->payment_method ? Str::headline($this->payment_method) : '—',
        };
    }

    public function markPaid(array $extra = []): self
    {
        if ($this->isPaid()) {
            return $this;
        }

        $this->update(array_merge([
            'status' => 'paid',
            'paid_at' => now(),
        ], $extra));

        if ($this->cart) {
            $this->cart->update(['status' => 'converted']);
        }

        $order = $this->fresh(['items']);

        try {
            app(\App\Services\AffiliateService::class)->attributeOrder($order);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Affiliate attribution failed', [
                'order_id' => $this->id,
                'error' => $e->getMessage(),
            ]);
        }

        app(\App\Services\OrderMailer::class)->paid($order);
        app(\App\Services\EvoraOrderClient::class)->push($order);

        return $order;
    }
}
