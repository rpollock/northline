@extends('layouts.app')

@section('title', 'Checkout | Northline')
@section('meta_robots', 'noindex,nofollow')
@section('canonical', route('checkout.show'))

@section('content')
    <section class="ap-shell py-10 lg:py-16">
        <h1 class="font-display text-4xl font-bold text-ap-navy sm:text-5xl">Checkout</h1>
        <p class="mt-3 max-w-2xl text-ap-muted">
            @if (($paymentProvider ?? 'dev') === 'stripe')
                Pay with Apple Pay, Google Pay or card. We ship with Royal Mail once Stripe confirms the payment.
            @else
                Checkout reserves the order and emails you a payment link straight away. We ship with Royal Mail once it is paid.
            @endif
        </p>

        @guest
            <p class="mt-4 text-sm text-ap-muted">
                Have an account?
                <a href="{{ route('account.login') }}" class="font-semibold text-ap-navy underline">Log in</a>
                for faster checkout, or
                <a href="{{ route('account.register') }}" class="font-semibold text-ap-navy underline">create one</a>.
            </p>
        @else
            <p class="mt-4 text-sm text-ap-muted">
                Signed in as <strong class="text-ap-navy">{{ auth()->user()->email }}</strong> —
                <a href="{{ route('account.dashboard') }}" class="font-semibold text-ap-navy underline">view your orders</a>.
            </p>
        @endguest

        @if (session('status'))
            <p class="mt-4 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-10 grid gap-10 lg:grid-cols-[1.3fr_0.9fr]">
            @csrf

            <div class="space-y-8">
                <div class="rounded-[1.4rem] border border-ap-line bg-ap-white p-6">
                    <h2 class="font-display text-2xl font-bold text-ap-navy">Contact</h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="customer_name">Full name</label>
                            <input id="customer_name" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                        <div>
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="email">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                        <div>
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="phone">Phone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.4rem] border border-ap-line bg-ap-white p-6">
                    <h2 class="font-display text-2xl font-bold text-ap-navy">Shipping address (UK)</h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_line1">Address line 1</label>
                            <input id="shipping_line1" name="shipping_line1" value="{{ old('shipping_line1', $user->shipping_line1 ?? '') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_line2">Address line 2</label>
                            <input id="shipping_line2" name="shipping_line2" value="{{ old('shipping_line2', $user->shipping_line2 ?? '') }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                        <div>
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_city">Town / city</label>
                            <input id="shipping_city" name="shipping_city" value="{{ old('shipping_city', $user->shipping_city ?? '') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                        <div>
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_county">County</label>
                            <input id="shipping_county" name="shipping_county" value="{{ old('shipping_county', $user->shipping_county ?? '') }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                        <div>
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_postcode">Postcode</label>
                            <input id="shipping_postcode" name="shipping_postcode" value="{{ old('shipping_postcode', $user->shipping_postcode ?? '') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.4rem] border border-ap-line bg-ap-white p-6">
                    <h2 class="font-display text-2xl font-bold text-ap-navy">Royal Mail shipping</h2>
                    @if ($qualifiesForFreeShipping)
                        <p class="mt-3 rounded-md border border-ap-teal/30 bg-ap-teal/10 px-3 py-2 text-sm text-ap-navy">
                            Free Special Delivery unlocked — your basket is over £{{ number_format($freeShippingThreshold, 0) }}.
                        </p>
                    @else
                        <p class="mt-3 text-sm text-ap-muted">
                            Free Special Delivery on orders over £{{ number_format($freeShippingThreshold, 0) }}.
                        </p>
                    @endif
                    <div class="mt-5 space-y-3">
                        @foreach ($shippingServices as $key => $service)
                            @php
                                $displayPrice = $qualifiesForFreeShipping ? 0 : (float) $service['price'];
                            @endphp
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-ap-line p-4 has-[:checked]:border-ap-navy has-[:checked]:bg-ap-surface">
                                <input
                                    type="radio"
                                    name="shipping_method"
                                    value="{{ $key }}"
                                    class="mt-1"
                                    @checked(old('shipping_method', 'special_delivery') === $key)
                                    required
                                >
                                <span class="flex-1">
                                    <span class="block font-bold text-ap-navy">{{ $service['label'] }}</span>
                                    <span class="block text-sm text-ap-muted">{{ $service['eta'] }}</span>
                                </span>
                                <span class="font-bold text-ap-navy">
                                    @if ($displayPrice <= 0)
                                        Free
                                    @else
                                        £{{ number_format($displayPrice, 2) }}
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-[1.4rem] border border-ap-line bg-ap-white p-6">
                    <h2 class="font-display text-2xl font-bold text-ap-navy">Extras</h2>
                    <div class="mt-5 grid gap-4">
                        <div>
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="discount_code">Discount code</label>
                            <input id="discount_code" name="discount_code" value="{{ old('discount_code') }}" placeholder="FIRST10" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                            <p class="mt-1 text-xs text-ap-muted">Use FIRST10 if you signed up via the email popup.</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="notes">Order notes</label>
                            <textarea id="notes" name="notes" rows="3" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">{{ old('notes') }}</textarea>
                        </div>
                        <label class="flex items-start gap-3 text-sm text-ap-muted">
                            <input type="checkbox" name="research_confirm" value="1" class="mt-1" @checked(old('research_confirm')) required>
                            @if ($cart->items->contains(fn ($item) => $item->product && ! $item->product->is_listed))
                                <span>I understand these products are supplied for laboratory research only, and are not for human or veterinary use.</span>
                            @else
                                <span>I understand these are food supplements, not medicines, and not a substitute for a varied diet. I will not exceed the stated dose, and I will keep them away from children.</span>
                            @endif
                        </label>
                    </div>
                </div>
            </div>

            <aside class="h-fit rounded-[1.4rem] border border-ap-line bg-ap-surface p-6">
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-muted">Order summary</p>
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ($cart->items as $item)
                        <li class="flex justify-between gap-3">
                            <span>{{ $item->product?->basketName() }} × {{ $item->quantity }}</span>
                            <span class="font-semibold">£{{ number_format($item->quantity * (float) $item->unit_price, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex justify-between border-t border-ap-line pt-4 text-sm">
                    <span>Subtotal</span>
                    <span class="font-bold">£{{ number_format($subtotal, 2) }}</span>
                </div>
                <p class="mt-2 text-xs text-ap-muted">Shipping &amp; discount applied at checkout. @if (($paymentProvider ?? 'dev') === 'stripe') Apple Pay, Google Pay and cards are on the secure payment page. @else We’ll email a payment link immediately. @endif</p>
                <p class="mt-2 text-xs text-ap-muted">All prices are in {{ config('business.currency') }} ({{ config('business.currency_symbol') }}). Payment is taken in full when you order.</p>
                <button type="submit" class="ap-btn mt-6 w-full">@if (($paymentProvider ?? 'dev') === 'stripe') Pay now @else Checkout @endif</button>
                <p class="mt-3 text-center text-xs text-ap-muted">
                    By placing your order you agree to our
                    <a class="underline" href="{{ route('policies.show', 'terms') }}" target="_blank">terms and payment terms</a>,
                    <a class="underline" href="{{ route('policies.show', 'shipping') }}" target="_blank">shipping</a> and
                    <a class="underline" href="{{ route('policies.show', 'returns') }}" target="_blank">returns</a> policies, and
                    <a class="underline" href="{{ route('policies.show', 'privacy') }}" target="_blank">privacy policy</a>.
                </p>
                <a href="{{ route('cart.show') }}" class="ap-btn-secondary mt-3 w-full">Back to basket</a>
            </aside>
        </form>
    </section>
@endsection
