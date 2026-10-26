@extends('layouts.app')

@section('title', ($order->isPaid() ? 'Order confirmed' : 'Order received').' | Evora')
@section('meta_robots', 'noindex,nofollow')

@push('analytics')
    @if (isset($order) && $order->isPaid() && config('analytics.enabled'))
        <script>
            if (typeof gtag === 'function') {
                gtag('event', 'purchase', {
                    transaction_id: @json($order->order_number),
                    value: {{ number_format((float) $order->total, 2, '.', '') }},
                    currency: @json(strtoupper((string) config('stripe.currency', 'gbp'))),
                    shipping: {{ number_format((float) ($order->shipping_amount ?? 0), 2, '.', '') }},
                    items: [
                        @foreach ($order->items as $item)
                        {
                            item_id: @json($item->product_slug ?: (string) $item->product_id),
                            item_name: @json($item->product_name),
                            quantity: {{ (int) $item->quantity }},
                            price: {{ number_format((float) $item->unit_price, 2, '.', '') }}
                        }@if (! $loop->last),@endif
                        @endforeach
                    ]
                });
                @if ($sendTo = config('analytics.ads_conversion_send_to'))
                gtag('event', 'conversion', {
                    send_to: @json($sendTo),
                    transaction_id: @json($order->order_number),
                    value: {{ number_format((float) $order->total, 2, '.', '') }},
                    currency: @json(strtoupper((string) config('stripe.currency', 'gbp')))
                });
                @endif
            }
        </script>
    @endif
@endpush

@section('content')
    <section class="ap-shell py-16 lg:py-24">
        <div class="mx-auto max-w-2xl text-center">
            @if ($order->isPaid())
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Payment received</p>
                <h1 class="font-display mt-3 text-4xl font-bold text-ap-navy sm:text-5xl">Thank you</h1>
                <p class="mt-4 text-ap-muted">
                    Order <strong class="text-ap-navy">{{ $order->order_number }}</strong> is confirmed.
                    We’ll despatch via {{ $order->shipping_method_label ?: 'Royal Mail' }}. A confirmation is on its way to {{ $order->email }}.
                </p>
            @elseif ($order->payment_method === 'open_banking')
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Confirming payment</p>
                <h1 class="font-display mt-3 text-4xl font-bold text-ap-navy sm:text-5xl">Almost there</h1>
                <p class="mt-4 text-ap-muted">
                    Order <strong class="text-ap-navy">{{ $order->order_number }}</strong> is waiting for your bank to confirm the Open Banking payment. This page will update when it lands.
                </p>
                <meta http-equiv="refresh" content="8">
            @elseif ($order->payment_method === 'mollie')
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Payment not completed</p>
                <h1 class="font-display mt-3 text-4xl font-bold text-ap-navy sm:text-5xl">Your order is reserved</h1>
                <p class="mt-4 text-ap-muted">
                    Mollie reports this payment as <strong class="text-ap-navy">{{ $order->mollie_payment_status ?: 'open' }}</strong>.
                    You can safely try payment again below.
                </p>
            @else
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Payment link sent</p>
                <h1 class="font-display mt-3 text-4xl font-bold text-ap-navy sm:text-5xl">Check your email</h1>
                <p class="mt-4 text-ap-muted">
                    Order <strong class="text-ap-navy">{{ $order->order_number }}</strong> is reserved.
                    We’ve emailed a payment link to <strong class="text-ap-navy">{{ $order->email }}</strong>.
                    We’ll despatch via {{ $order->shipping_method_label ?: 'Royal Mail' }} once it is paid.
                </p>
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
            @php($storefront = rtrim((string) config('services.catalogue.url'), '/'))
            @if (! $order->isPaid() && ! empty($paymentUrl))
                <a href="{{ $paymentUrl }}" class="ap-btn mt-8">Pay £{{ number_format((float) $order->total, 2) }} now</a>
                <p class="mt-3 text-xs text-ap-muted">The same link is in the email we just sent.</p>
                <a href="{{ $storefront }}/products" class="ap-btn-secondary mt-4">Continue shopping</a>
            @else
                <a href="{{ $storefront }}/products" class="ap-btn mt-8">Continue shopping</a>
            @endif
        </div>
    </section>
@endsection
