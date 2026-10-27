<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BasketHandoffController extends Controller
{
    public function __construct(private CartService $carts) {}

    public function store(Request $request): RedirectResponse
    {
        $this->validateOrigin($request);

        $decoded = json_decode((string) $request->input('items'), true);
        if (! is_array($decoded) || $decoded === [] || count($decoded) > 20) {
            throw ValidationException::withMessages([
                'items' => 'Your basket could not be transferred. Please return to the shop and try again.',
            ]);
        }

        $quantities = [];
        foreach ($decoded as $line) {
            $externalId = trim((string) ($line['external_variant_id'] ?? ''));
            $quantity = filter_var($line['quantity'] ?? null, FILTER_VALIDATE_INT);

            if ($externalId === '' || ! preg_match('/^\d{6,32}$/', $externalId) || $quantity === false || $quantity < 1 || $quantity > 99) {
                throw ValidationException::withMessages([
                    'items' => 'Your basket contains an invalid product or quantity.',
                ]);
            }

            $quantities[$externalId] = min(99, ($quantities[$externalId] ?? 0) + $quantity);
        }

        $products = Product::query()
            ->whereIn('external_variant_id', array_keys($quantities))
            ->get()
            ->keyBy('external_variant_id');

        if ($products->count() !== count($quantities)) {
            throw ValidationException::withMessages([
                'items' => 'One or more products are not available on the checkout site.',
            ]);
        }

        foreach ($quantities as $externalId => $quantity) {
            $product = $products->get($externalId);
            if ($product && ! $product->canOrder($quantity)) {
                throw ValidationException::withMessages([
                    'items' => $product->basketName().' is out of stock.',
                ]);
            }
        }

        $this->rememberReturnUrl($request);
        $this->rememberVisitor($request);

        $token = Str::random(64);
        $catalogueCart = (string) $request->input('catalogue_cart');
        if (! preg_match('/^[A-Za-z0-9]{48}$/', $catalogueCart)) {
            $catalogueCart = null;
        }

        DB::transaction(function () use ($products, $quantities, $token, $catalogueCart): void {
            $cart = Cart::query()->create([
                'session_id' => null,
                'status' => 'active',
                'handoff_token_hash' => hash('sha256', $token),
                'handoff_expires_at' => now()->addMinutes(15),
                'catalogue_cart_token' => $catalogueCart,
            ]);

            foreach ($quantities as $externalId => $quantity) {
                $product = $products->get($externalId);
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);
            }
        });

        return redirect()->route('checkout.handoff.consume', ['token' => $token]);
    }

    public function consume(string $token): RedirectResponse
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{64}$/', $token), 404);

        $cart = Cart::query()
            ->where('handoff_token_hash', hash('sha256', $token))
            ->where('status', 'active')
            ->where('handoff_expires_at', '>', now())
            ->firstOrFail();

        $cart->forceFill([
            'handoff_token_hash' => null,
            'handoff_expires_at' => null,
        ])->save();

        $this->carts->claimHandoffCart($cart);

        return redirect()
            ->route('checkout.show')
            ->with('status', 'Your basket has been transferred securely.');
    }

    private function rememberVisitor(Request $request): void
    {
        $visitor = (string) $request->input('visitor_id');
        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $visitor)) {
            $request->session()->put('storefront.visitor_id', $visitor);
        }
    }

    private function rememberReturnUrl(Request $request): void
    {
        $returnTo = $this->allowedReturnUrl((string) $request->input('return_to'));
        if ($returnTo !== null) {
            $request->session()->put('storefront.return_to', $returnTo);
        }
    }

    private function allowedReturnUrl(string $url): ?string
    {
        $parts = parse_url(trim($url));
        if (! is_array($parts) || ! in_array($parts['scheme'] ?? '', ['http', 'https'], true) || empty($parts['host'])) {
            return null;
        }

        $origin = $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
        foreach ($this->allowedOrigins() as $allowed) {
            if (hash_equals($allowed, $origin)) {
                return $url;
            }
        }

        return null;
    }

    private function validateOrigin(Request $request): void
    {
        $origin = $this->normalizeOrigin((string) $request->header('Origin'));
        if ($origin === '') {
            return;
        }

        foreach ($this->allowedOrigins() as $allowed) {
            if (hash_equals($allowed, $origin)) {
                return;
            }
        }

        abort(403, 'This basket handoff did not come from the configured storefront.');
    }

    /**
     * @return list<string>
     */
    private function allowedOrigins(): array
    {
        $configured = preg_split('/[\s,]+/', (string) config('services.storefront.origin')) ?: [];
        $origins = [];

        foreach ([...$configured, ...config('services.storefront.origins', [])] as $value) {
            $normalized = $this->normalizeOrigin((string) $value);
            if ($normalized === '') {
                continue;
            }

            $origins[] = $normalized;
            $origins[] = str_replace('://127.0.0.1', '://localhost', $normalized);
            $origins[] = str_replace('://localhost', '://127.0.0.1', $normalized);
        }

        return array_values(array_unique($origins));
    }

    private function normalizeOrigin(string $origin): string
    {
        return rtrim(trim($origin), '/');
    }
}
