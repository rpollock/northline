<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\EmailSubscriber;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class CartService
{
    public const CART_COOKIE = 'northline_cart_id';

    public function current(): Cart
    {
        $sessionId = Session::getId();
        $cart = $this->resolveActiveCart($sessionId);

        if ($cart && $cart->items()->exists()) {
            $this->remember($cart, $sessionId);

            return $cart->load('items.product');
        }

        // Pay now marks the basket converted only after Stripe is paid. If the
        // customer comes back before that, the converted basket is still theirs.
        $recovered = $this->recoverUnpaidCart($sessionId);
        if ($recovered) {
            if ($cart && $cart->id !== $recovered->id && ! $cart->items()->exists()) {
                $cart->update(['status' => 'abandoned']);
            }
            $this->remember($recovered, $sessionId);

            return $recovered->load('items.product');
        }

        if (! $cart) {
            $cart = Cart::query()->create([
                'user_id' => Auth::id(),
                'session_id' => $sessionId,
                'status' => 'active',
            ]);
        }

        $this->remember($cart, $sessionId);

        return $cart->load('items.product');
    }

    protected function resolveActiveCart(string $sessionId): ?Cart
    {
        $remembered = $this->rememberedActiveCart();

        if (Auth::check()) {
            $userCart = Cart::query()
                ->where('user_id', Auth::id())
                ->where('status', 'active')
                ->latest('id')
                ->first();

            if ($remembered && $userCart && $remembered->id !== $userCart->id) {
                if ($remembered->items()->exists() && ! $userCart->items()->exists()) {
                    $userCart->update(['status' => 'abandoned']);

                    return $remembered;
                }

                if ($remembered->items()->exists() && $userCart->items()->exists()) {
                    $this->mergeItems($remembered, $userCart);
                    $remembered->items()->delete();
                    $remembered->update(['status' => 'merged']);

                    return $userCart->fresh();
                }
            }

            if ($userCart && ($userCart->items()->exists() || ! $remembered || ! $remembered->items()->exists())) {
                return $userCart;
            }
        }

        if ($remembered) {
            return $remembered;
        }

        return Cart::query()
            ->where('session_id', $sessionId)
            ->where('status', 'active')
            ->latest('id')
            ->first();
    }

    protected function rememberedActiveCart(): ?Cart
    {
        foreach ([Session::get('cart_id'), request()->cookie(self::CART_COOKIE)] as $rememberedId) {
            if (! $rememberedId) {
                continue;
            }

            $cart = Cart::query()
                ->where('id', $rememberedId)
                ->where('status', 'active')
                ->first();

            if ($cart) {
                return $cart;
            }
        }

        return null;
    }

    /**
     * A basket that was sent to Stripe and not paid is still the customer's basket.
     */
    protected function recoverUnpaidCart(string $sessionId): ?Cart
    {
        $rememberedIds = collect([Session::get('cart_id'), request()->cookie(self::CART_COOKIE)])
            ->filter()
            ->values();

        $cart = Cart::query()
            ->where('status', 'converted')
            ->whereHas('items')
            ->where(function ($query) use ($sessionId, $rememberedIds): void {
                $query->where('session_id', $sessionId);
                if ($rememberedIds->isNotEmpty()) {
                    $query->orWhereIn('id', $rememberedIds->all());
                }
                if (Auth::check()) {
                    $query->orWhere('user_id', Auth::id());
                }
            })
            ->where('updated_at', '>=', now()->subDay())
            ->latest('id')
            ->first();

        if (! $cart) {
            return null;
        }

        $order = Order::query()->where('cart_id', $cart->id)->latest('id')->first();
        if (! $order || $order->payment_method !== 'stripe' || $order->isPaid() || $order->status === 'cancelled') {
            return null;
        }

        $cart->update(['status' => 'active']);

        return $cart;
    }

    protected function mergeItems(Cart $from, Cart $into): void
    {
        foreach ($from->items as $item) {
            $existing = $into->items()->where('product_id', $item->product_id)->first();
            if ($existing) {
                $existing->update([
                    'quantity' => $existing->quantity + $item->quantity,
                    'unit_price' => $item->unit_price,
                ]);
            } else {
                $into->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                ]);
            }
        }
    }

    protected function remember(Cart $cart, string $sessionId): void
    {
        Session::put('cart_id', $cart->id);
        Cookie::queue(cookie(self::CART_COOKIE, (string) $cart->id, 60 * 24 * 30));

        $updates = [];
        if ($cart->session_id !== $sessionId) {
            $updates['session_id'] = $sessionId;
        }
        if (Auth::check() && blank($cart->user_id)) {
            $updates['user_id'] = Auth::id();
        }
        if ($updates !== []) {
            $cart->update($updates);
        }
    }

    public function claimHandoffCart(Cart $cart): Cart
    {
        $this->remember($cart, Session::getId());

        return $cart->fresh(['items.product']);
    }

    /**
     * Attach the guest basket to the signed-in customer (merge if needed).
     */
    public function claimForUser(int $userId): Cart
    {
        $sessionId = Session::getId();
        $guestCart = $this->findRememberedGuestCart($userId);

        $userCart = Cart::query()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->first();

        if ($guestCart && $userCart && $guestCart->id !== $userCart->id) {
            foreach ($guestCart->items as $item) {
                $existing = $userCart->items()->where('product_id', $item->product_id)->first();
                if ($existing) {
                    $existing->update([
                        'quantity' => $existing->quantity + $item->quantity,
                        'unit_price' => $item->unit_price,
                    ]);
                } else {
                    $userCart->items()->create([
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                    ]);
                }
            }

            $guestCart->items()->delete();
            $guestCart->update(['status' => 'merged']);
            $this->remember($userCart->fresh(['items.product']), $sessionId);

            return $userCart->fresh(['items.product']);
        }

        if ($guestCart) {
            $guestCart->update(['user_id' => $userId]);
            $this->remember($guestCart->fresh(['items.product']), $sessionId);

            return $guestCart->fresh(['items.product']);
        }

        if ($userCart) {
            $this->remember($userCart->load('items.product'), $sessionId);

            return $userCart;
        }

        return $this->current();
    }

    protected function findRememberedGuestCart(int $userId): ?Cart
    {
        foreach ([Session::get('cart_id'), request()->cookie(self::CART_COOKIE)] as $rememberedId) {
            if (! $rememberedId) {
                continue;
            }

            $cart = Cart::query()
                ->with('items')
                ->where('id', $rememberedId)
                ->where('status', 'active')
                ->where(function ($query) use ($userId) {
                    $query->whereNull('user_id')->orWhere('user_id', $userId);
                })
                ->first();

            if ($cart) {
                return $cart;
            }
        }

        return Cart::query()
            ->with('items')
            ->where('session_id', Session::getId())
            ->where('status', 'active')
            ->whereNull('user_id')
            ->first();
    }

    public function add(Product $product, int $quantity = 1): Cart
    {
        $cart = $this->current();
        $quantity = max(1, $quantity);

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->update([
                'quantity' => $item->quantity + $quantity,
                'unit_price' => $product->price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
            ]);
        }

        return $cart->fresh(['items.product']);
    }

    public function updateQuantity(CartItem $item, int $quantity): Cart
    {
        if ($quantity < 1) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }

        return $this->current();
    }

    public function remove(CartItem $item): Cart
    {
        $item->delete();

        return $this->current();
    }

    public function count(): int
    {
        return (int) $this->current()->items()->sum('quantity');
    }

    public function subtotal(Cart $cart): float
    {
        return round((float) $cart->items->sum(fn (CartItem $item) => $item->quantity * (float) $item->unit_price), 2);
    }

    /**
     * @return array{amount: float, coupon: bool, message: ?string, code: string}
     */
    public function resolveDiscount(Cart $cart, ?string $email, ?string $code): array
    {
        $normalized = strtoupper(trim((string) $code));
        $empty = ['amount' => 0.0, 'coupon' => false, 'message' => null, 'code' => $normalized];

        if ($normalized === '') {
            return $empty;
        }

        try {
            $quote = app(EvoraCouponClient::class)->quote($normalized, $this->subtotal($cart));
        } catch (\Throwable $exception) {
            report($exception);

            return [
                'amount' => 0.0,
                'coupon' => false,
                'message' => 'Discount codes cannot be checked right now. Please try again.',
                'code' => $normalized,
            ];
        }

        if ($quote['status'] === 'applied') {
            return [
                'amount' => $quote['discount'],
                'coupon' => true,
                'message' => null,
                'code' => $quote['code'],
            ];
        }

        if ($quote['status'] === 'rejected') {
            return [
                'amount' => 0.0,
                'coupon' => false,
                'message' => $quote['message'] ?: 'That discount code is not valid.',
                'code' => $normalized,
            ];
        }

        $firstOrder = $this->discountForEmail($cart, $email, $normalized);
        if ($firstOrder > 0) {
            return ['amount' => $firstOrder, 'coupon' => false, 'message' => null, 'code' => 'FIRST10'];
        }

        if (app(EvoraCouponClient::class)->configured() && ! app(AffiliateService::class)->findApproved($normalized)) {
            $empty['message'] = 'That discount code is not valid.';
        }

        return $empty;
    }

    public function discountForEmail(Cart $cart, ?string $email, ?string $code): float
    {
        if (blank($email) || blank($code)) {
            return 0.0;
        }

        $code = strtoupper(trim($code));
        if ($code !== 'FIRST10') {
            return 0.0;
        }

        $subscriber = EmailSubscriber::query()
            ->where('email', strtolower($email))
            ->where('discount_code', 'FIRST10')
            ->exists();

        if (! $subscriber) {
            return 0.0;
        }

        return round($this->subtotal($cart) * 0.10, 2);
    }
}
