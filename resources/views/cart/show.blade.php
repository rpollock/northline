@extends('layouts.app')

@section('title', 'Basket | Evora')
@section('meta_robots', 'noindex,nofollow')
@section('canonical', route('cart.show'))

@section('content')
    <section class="ap-shell py-10 lg:py-16">
        <h1 class="font-display text-4xl font-bold text-ap-navy sm:text-5xl">Your basket</h1>

        @if (session('status'))
            <p class="mt-4 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">
                {{ session('status') }}
            </p>
        @endif

        @if ($cart->items->isEmpty())
            <p class="mt-8 text-ap-muted">Your basket is empty.</p>
        @else
            <div class="mt-10 grid gap-10 lg:grid-cols-[1.4fr_0.8fr]">
                <div class="space-y-4">
                    @foreach ($cart->items as $item)
                        <div class="flex flex-col gap-4 rounded-[1.4rem] border border-ap-line bg-ap-white p-5 sm:flex-row sm:items-center">
                            @if ($item->product?->imageSrc())
                                <img src="{{ $item->product->imageSrc() }}" alt="{{ $item->product->image_alt ?: $item->product->name }}" class="h-24 w-24 object-contain">
                            @endif
                            <div class="flex-1">
                                <a href="{{ route('products.show', $item->product) }}" class="font-display text-xl font-bold text-ap-navy hover:underline">
                                    {{ $item->product?->basketName() }}
                                </a>
                                <p class="mt-1 text-sm text-ap-muted">£{{ number_format((float) $item->unit_price, 2) }} each</p>
                            </div>
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label class="sr-only" for="qty-{{ $item->id }}">Quantity</label>
                                <input id="qty-{{ $item->id }}" type="number" min="0" max="99" name="quantity" value="{{ $item->quantity }}" class="w-20 rounded-md border border-ap-line px-3 py-2 text-sm">
                                <button type="submit" class="ap-btn-secondary text-xs! px-3! py-2!">Update</button>
                            </form>
                            <p class="font-bold text-ap-navy">£{{ number_format($item->quantity * (float) $item->unit_price, 2) }}</p>
                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-ap-muted hover:text-ap-navy">Remove</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <aside class="h-fit rounded-[1.4rem] border border-ap-line bg-ap-surface p-6">
                    <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-muted">Summary</p>
                    <div class="mt-4 flex justify-between text-sm">
                        <span>Subtotal</span>
                        <span class="font-bold">£{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <p class="mt-2 text-xs text-ap-muted">Shipping calculated at checkout (Royal Mail).</p>
                    <p class="mt-4 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-950">
                        Due to high order volumes, dispatch may take up to one additional working day.
                    </p>
                    <a href="{{ route('checkout.show') }}" class="ap-btn mt-6 w-full">Checkout</a>
                    <a href="{{ route('products.index') }}" class="ap-btn-secondary mt-3 w-full">Continue shopping</a>
                </aside>
            </div>
        @endif
    </section>
@endsection
