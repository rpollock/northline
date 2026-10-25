@extends('layouts.app')

@section('title', 'Pay '.$order->order_number.' | Evora')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="ap-shell py-16 lg:py-24">
        @include('partials.site-back')
        <div class="mx-auto mt-4 max-w-2xl text-center">
            <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Payment</p>
            <h1 class="font-display mt-3 text-4xl font-bold text-ap-navy sm:text-5xl">Pay to dispatch</h1>
            <p class="mt-4 text-ap-muted">
                Order <strong class="text-ap-navy">{{ $order->order_number }}</strong>
                is reserved. Pay £{{ number_format((float) $order->total, 2) }} and we’ll ship via {{ $order->shipping_method_label ?: 'Royal Mail' }}.
            </p>

            @if (session('status'))
                <p class="mt-4 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5 text-left">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-8 rounded-[1.4rem] border border-ap-line bg-ap-surface p-6 text-left text-sm">
                <p class="font-bold text-ap-navy">Items</p>
                <ul class="mt-3 space-y-2">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-3">
                            <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                            <span>£{{ number_format((float) $item->line_total, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 space-y-1 border-t border-ap-line pt-4">
                    <div class="flex justify-between"><span>Subtotal</span><span>£{{ number_format((float) $order->subtotal, 2) }}</span></div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="flex justify-between text-ap-teal-deep"><span>Discount</span><span>−£{{ number_format((float) $order->discount_amount, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Shipping</span><span>£{{ number_format((float) $order->shipping_amount, 2) }}</span></div>
                    <div class="flex justify-between font-bold text-ap-navy"><span>Total</span><span>£{{ number_format((float) $order->total, 2) }}</span></div>
                </div>
            </div>

            <form method="POST" action="{{ route('checkout.pay.start', ['order' => $order->order_number, 'token' => $token]) }}" class="mt-8">
                @csrf
                <button type="submit" class="ap-btn w-full sm:w-auto">
                    Pay £{{ number_format((float) $order->total, 2) }} now
                </button>
            </form>
            @if ($provider === 'dev')
                <p class="mt-4 text-xs text-ap-muted">Local test mode — this marks the order paid so you can test fulfilment.</p>
            @elseif ($provider === 'mollie')
                <p class="mt-4 text-xs text-ap-muted">You’ll continue to Mollie’s secure checkout to choose an available payment method.</p>
            @elseif ($provider === 'open_banking')
                <p class="mt-4 text-xs text-ap-muted">You’ll approve the payment in your UK bank app. No card details.</p>
            @elseif ($provider === 'stripe')
                <p class="mt-4 text-xs text-ap-muted">You’ll continue to Apple Pay, Google Pay or card payment.</p>
            @endif
        </div>
    </section>
@endsection
