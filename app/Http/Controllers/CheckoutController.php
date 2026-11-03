<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\AffiliateService;
use App\Services\CartService;
use App\Services\EvoraCartEmailClient;
use App\Services\EvoraCouponClient;
use App\Services\EvoraOrderClient;
use App\Services\FenaOpenBankingService;
use App\Services\MolliePaymentService;
use App\Services\PaymentLinkService;
use App\Services\RoyalMail\RoyalMailShippingService;
use App\Services\StripeCheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $carts,
        private StripeCheckoutService $stripe,
        private FenaOpenBankingService $fena,
        private MolliePaymentService $mollie,
        private RoyalMailShippingService $royalMail,
        private PaymentLinkService $paymentLinks,
    ) {}

    public function show(): View|RedirectResponse
    {
        $cart = $this->carts->current();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('status', 'Your basket is empty.');
        }

        $subtotal = $this->carts->subtotal($cart);
        $user = Auth::user();
        $shippingMethod = (string) old('shipping_method', 'special_delivery');

        return view('checkout.show', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shippingServices' => $this->royalMail->services(),
            'shippingAmount' => $this->royalMail->priceFor($shippingMethod, $subtotal),
            'freeShippingThreshold' => $this->royalMail->freeShippingThreshold(),
            'qualifiesForFreeShipping' => $subtotal >= $this->royalMail->freeShippingThreshold(),
            'user' => $user,
            'paymentProvider' => $this->paymentProvider(),
        ]);
    }

    public function quoteDiscount(Request $request): JsonResponse
    {
        $cart = $this->carts->current();

        if ($cart->items->isEmpty()) {
            return response()->json(['message' => 'Your basket is empty.'], 422);
        }

        $data = $request->validate([
            'discount_code' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'shipping_method' => ['nullable', 'string'],
        ]);

        $email = strtolower(trim((string) ($data['email'] ?? '')));
        if ($email !== '' && $cart->email !== $email) {
            $cart->update(['email' => $email]);
            app(EvoraCartEmailClient::class)->remember($cart->catalogue_cart_token, $email);
        }

        $resolved = $this->carts->resolveDiscount(
            $cart,
            $data['email'] ?? null,
            $data['discount_code'] ?? null
        );
        $subtotal = $this->carts->subtotal($cart);
        $discount = $resolved['message'] ? 0.0 : (float) $resolved['amount'];
        $goods = max(0, round($subtotal - $discount, 2));
        $shipping = [];

        foreach (array_keys($this->royalMail->services()) as $key) {
            $shipping[$key] = $this->royalMail->priceFor($key, $goods);
        }

        $method = $data['shipping_method'] ?? 'special_delivery';
        if (! array_key_exists($method, $shipping)) {
            $method = (string) array_key_first($shipping);
        }

        $shippingAmount = $shipping[$method] ?? 0.0;

        return response()->json([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'code' => $resolved['code'],
            'message' => $resolved['message'],
            'applied' => $discount > 0,
            'shipping' => $shipping,
            'shipping_amount' => $shippingAmount,
            'total' => round($goods + $shippingAmount, 2),
            'free_shipping' => $goods >= $this->royalMail->freeShippingThreshold(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $this->carts->current();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('status', 'Your basket is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'shipping_line1' => ['required', 'string', 'max:255'],
            'shipping_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_county' => ['nullable', 'string', 'max:120'],
            'shipping_postcode' => ['required', 'string', 'max:20'],
            'shipping_method' => ['required', 'string', 'in:'.implode(',', array_keys($this->royalMail->services()))],
            'discount_code' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'research_confirm' => ['accepted'],
        ]);

        $service = $this->royalMail->service($validated['shipping_method']);
        $subtotal = $this->carts->subtotal($cart);
        $resolved = $this->carts->resolveDiscount(
            $cart,
            $validated['email'],
            $validated['discount_code'] ?? null
        );
        if ($resolved['message']) {
            throw ValidationException::withMessages([
                'discount_code' => $resolved['message'],
            ]);
        }
        $discount = $resolved['amount'];
        $affiliateCode = app(AffiliateService::class)
            ->codeFromRequest($validated['discount_code'] ?? null);
        $storedCode = null;
        if ($discount > 0) {
            $storedCode = $resolved['code'];
        } elseif ($affiliateCode) {
            $storedCode = $affiliateCode;
        }
        $shippingAmount = $this->royalMail->priceFor(
            $validated['shipping_method'],
            max(0, $subtotal - $discount)
        );
        $total = round($subtotal - $discount + $shippingAmount, 2);

        $shippingAddress = collect([
            $validated['customer_name'],
            $validated['shipping_line1'],
            $validated['shipping_line2'] ?? null,
            $validated['shipping_city'],
            $validated['shipping_county'] ?? null,
            strtoupper($validated['shipping_postcode']),
            'United Kingdom',
        ])->filter()->implode("\n");

        if ($this->stripe->isConfigured()) {
            $this->supersedePendingOrders($cart);
        }

        $order = DB::transaction(function () use ($cart, $validated, $service, $subtotal, $discount, $shippingAmount, $total, $shippingAddress, $storedCode) {
            $userId = Auth::id() ?? $cart->user_id;

            $order = Order::query()->create([
                'user_id' => $userId,
                'cart_id' => $cart->id,
                'email' => strtolower($validated['email']),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'] ?? null,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total' => $total,
                'discount_code' => $storedCode,
                'shipping_address' => $shippingAddress,
                'notes' => $validated['notes'] ?? null,
                'payment_method' => 'payment_link',
                'shipping_method' => $validated['shipping_method'],
                'shipping_method_label' => $service['label'] ?? null,
                'shipping_amount' => $shippingAmount,
                'shipping_line1' => $validated['shipping_line1'],
                'shipping_line2' => $validated['shipping_line2'] ?? null,
                'shipping_city' => $validated['shipping_city'],
                'shipping_county' => $validated['shipping_county'] ?? null,
                'shipping_postcode' => strtoupper($validated['shipping_postcode']),
                'shipping_country' => 'GB',
            ]);

            foreach ($cart->items as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product?->basketName() ?? 'Product',
                    'product_slug' => $item->product?->slug,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => round($item->quantity * (float) $item->unit_price, 2),
                    'supplier_unit_cost' => $item->product?->supplier_unit_cost,
                ]);
            }

            $cartUpdates = [
                'email' => strtolower($validated['email']),
                'user_id' => $userId,
            ];
            // Stripe takes the customer away. Keep the basket until the payment
            // is confirmed, so Back from the card page does not show an empty basket.
            if (! $this->stripe->isConfigured()) {
                $cartUpdates['status'] = 'converted';
            }
            $cart->update($cartUpdates);

            if ($userId && ($user = Auth::user())) {
                $user->update([
                    'name' => $validated['customer_name'],
                    'phone' => $validated['phone'] ?? $user->phone,
                    'shipping_line1' => $validated['shipping_line1'],
                    'shipping_line2' => $validated['shipping_line2'] ?? null,
                    'shipping_city' => $validated['shipping_city'],
                    'shipping_county' => $validated['shipping_county'] ?? null,
                    'shipping_postcode' => strtoupper($validated['shipping_postcode']),
                ]);
            }

            return $order;
        });

        if ($resolved['coupon']) {
            app(EvoraCouponClient::class)->redeem($resolved['code'], $order->order_number);
        }

        $order->load('items');
        app(EvoraOrderClient::class)->push($order);

        if ($this->stripe->isConfigured()) {
            return $this->startPayment($order);
        }

        try {
            $this->paymentLinks->send($order);
        } catch (\Throwable $e) {
            report($e);
        }

        if ($this->mollie->isConfigured()) {
            return $this->startPayment($order);
        }

        return redirect()
            ->route('checkout.success')
            ->with('order_number', $order->order_number);
    }

    public function success(Request $request): View|RedirectResponse
    {
        $sessionId = $request->string('session_id')->toString();

        if ($sessionId !== '' && $this->stripe->isConfigured()) {
            try {
                $session = $this->stripe->retrieveSession($sessionId);
                $orderId = $session->metadata['order_id'] ?? $session->client_reference_id ?? null;
                $order = $orderId ? Order::query()->with('items')->find($orderId) : null;

                if ($order && ($session->payment_status === 'paid' || $session->status === 'complete')) {
                    $this->stripe->markOrderPaidFromSession($order, $session);

                    return view('checkout.success', [
                        'order' => $order->fresh('items'),
                        'paymentUrl' => null,
                    ]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $orderNumber = $request->query('order_number') ?: $request->session()->get('order_number');
        $order = $orderNumber
            ? Order::query()->with('items')->where('order_number', $orderNumber)->first()
            : null;

        if (! $order) {
            return redirect()->route('home');
        }

        if ($order->payment_method === 'open_banking' && ! $order->isPaid()) {
            $order = $this->fena->reconcileFromHashedId($order)->load('items');
        }

        return view('checkout.success', [
            'order' => $order,
            'paymentUrl' => $order->isPaid() ? null : $this->paymentLinks->url($order),
        ]);
    }

    public function pay(Order $order, string $token): View|RedirectResponse
    {
        abort_unless($this->paymentLinks->matches($order, $token), 404);

        $order->load('items');

        if ($order->isPaid()) {
            return redirect()
                ->route('checkout.success')
                ->with('order_number', $order->order_number);
        }

        return view('checkout.pay', [
            'order' => $order,
            'token' => $token,
            'provider' => $this->paymentProvider(),
        ]);
    }

    public function payStart(Order $order, string $token): RedirectResponse
    {
        abort_unless($this->paymentLinks->matches($order, $token), 404);

        $order->load('items');

        if ($order->isPaid()) {
            return redirect()
                ->route('checkout.success')
                ->with('order_number', $order->order_number);
        }

        return $this->startPayment($order);
    }

    public function fenaReturn(Order $order): View
    {
        $order->load('items');

        if (! $order->isPaid() && $this->fena->isConfigured()) {
            $order = $this->fena->reconcileFromHashedId($order)->load('items');
        }

        return view('checkout.success', [
            'order' => $order,
            'paymentUrl' => $order->isPaid() ? null : $this->paymentLinks->url($order),
        ]);
    }

    public function mollieReturn(Order $order, string $token): View
    {
        abort_unless($this->paymentLinks->matches($order, $token), 404);

        try {
            $order = $this->mollie->reconcile($order)->load('items');
        } catch (\Throwable $e) {
            report($e);
            $order->load('items');
        }

        return view('checkout.success', [
            'order' => $order,
            'paymentUrl' => $order->isPaid() ? null : $this->paymentLinks->url($order),
        ]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        if (! $order->isPaid() && $order->cart && $order->cart->status === 'converted') {
            $order->cart->update(['status' => 'active']);
            $this->carts->claimHandoffCart($order->cart);
        }

        if (! $order->isPaid() && filled($order->payment_token)) {
            return redirect()
                ->route('checkout.pay', [
                    'order' => $order->order_number,
                    'token' => $order->payment_token,
                ])
                ->with('status', 'Payment cancelled. You can try again from this page.');
        }

        return redirect()
            ->route('checkout.show')
            ->with('status', 'Payment cancelled. Your basket is still here.');
    }

    protected function supersedePendingOrders(Cart $cart): void
    {
        $pending = Order::query()
            ->where('cart_id', $cart->id)
            ->where('status', 'pending')
            ->whereNull('paid_at')
            ->get();

        foreach ($pending as $order) {
            $this->stripe->expire($order);
            $order->update(['status' => 'cancelled']);
        }
    }

    protected function startPayment(Order $order): RedirectResponse
    {
        if ($this->stripe->isConfigured()) {
            try {
                $session = $this->stripe->createSession($order);

                return redirect()->away($session->url);
            } catch (\Throwable $e) {
                report($e);

                return redirect()
                    ->route('checkout.pay', [
                        'order' => $order->order_number,
                        'token' => $order->payment_token,
                    ])
                    ->withErrors(['checkout' => 'Unable to start card payment: '.$e->getMessage()]);
            }
        }

        if ($this->mollie->isConfigured()) {
            try {
                return redirect()->away($this->mollie->createPayment($order));
            } catch (\Throwable $e) {
                report($e);

                return redirect()
                    ->route('checkout.pay', [
                        'order' => $order->order_number,
                        'token' => $this->paymentLinks->tokenFor($order),
                    ])
                    ->withErrors(['checkout' => 'Unable to start the Mollie payment. Please try again.']);
            }
        }

        if ($this->fena->isConfigured()) {
            try {
                $link = $this->fena->createPaymentLink($order);

                return redirect()->away($link);
            } catch (\Throwable $e) {
                report($e);

                return redirect()
                    ->route('checkout.pay', [
                        'order' => $order->order_number,
                        'token' => $order->payment_token,
                    ])
                    ->withErrors(['checkout' => 'Unable to start pay-by-bank: '.$e->getMessage()]);
            }
        }

        if (! app()->environment(['local', 'testing'])) {
            return redirect()
                ->route('checkout.pay', [
                    'order' => $order->order_number,
                    'token' => $order->payment_token,
                ])
                ->withErrors(['checkout' => 'Payment is not configured yet. We will email a new link as soon as it is live.']);
        }

        $order->markPaid(['payment_method' => 'dev']);
        $order->update([
            'notes' => trim(($order->notes ? $order->notes."\n" : '').'[Dev] Paid without a live payment provider.'),
        ]);

        return redirect()
            ->route('checkout.success')
            ->with('order_number', $order->order_number);
    }

    protected function paymentProvider(): string
    {
        if ($this->stripe->isConfigured()) {
            return 'stripe';
        }

        if ($this->mollie->isConfigured()) {
            return 'mollie';
        }

        if ($this->fena->isConfigured()) {
            return 'open_banking';
        }

        return 'dev';
    }
}
