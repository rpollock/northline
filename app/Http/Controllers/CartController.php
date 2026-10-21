<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $carts) {}

    public function show(): View
    {
        $cart = $this->carts->current();

        return view('cart.show', [
            'cart' => $cart,
            'subtotal' => $this->carts->subtotal($cart),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $this->carts->add($product, (int) ($validated['quantity'] ?? 1));

        return redirect()
            ->route('cart.show')
            ->with('status', $product->name.' added to basket.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $this->ensureOwnsItem($item);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->carts->updateQuantity($item, (int) $validated['quantity']);

        return redirect()->route('cart.show')->with('status', 'Basket updated.');
    }

    public function destroy(CartItem $item): RedirectResponse
    {
        $this->ensureOwnsItem($item);
        $this->carts->remove($item);

        return redirect()->route('cart.show')->with('status', 'Item removed.');
    }

    protected function ensureOwnsItem(CartItem $item): void
    {
        abort_unless($item->cart_id === $this->carts->current()->id, 403);
    }
}
