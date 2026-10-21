@extends('layouts.app')

@section('title', 'Order '.$order->order_number.' | Northline')
@section('meta_robots', 'noindex,nofollow')

@section('content')
<section class="ap-shell py-10 md:py-14">
    <a href="{{ route('account.dashboard') }}" class="text-sm font-semibold text-ap-navy underline">← Back to orders</a>
    <h1 class="mt-4 font-display text-3xl font-bold text-ap-navy">Order {{ $order->order_number }}</h1>
    <p class="mt-2 text-sm text-ap-muted">
        Placed {{ $order->created_at?->format('d M Y H:i') }} ·
        <span class="capitalize">{{ $order->status }}</span>
        · {{ $order->paymentMethodLabel() }}
    </p>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="border border-ap-line bg-ap-white p-6">
            <h2 class="font-display text-xl font-bold text-ap-navy">Items</h2>
            <ul class="mt-4 space-y-3 text-sm">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-4 border-b border-ap-line pb-3">
                        <span>
                            <span class="font-semibold text-ap-navy">{{ $item->product_name }}</span>
                            <span class="text-ap-muted"> × {{ $item->quantity }}</span>
                        </span>
                        <span>£{{ number_format((float) $item->line_total, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-4 space-y-1 text-sm">
                <div class="flex justify-between"><dt class="text-ap-muted">Subtotal</dt><dd>£{{ number_format((float) $order->subtotal, 2) }}</dd></div>
                @if ((float) $order->discount_amount > 0)
                    <div class="flex justify-between"><dt class="text-ap-muted">Discount</dt><dd>−£{{ number_format((float) $order->discount_amount, 2) }}</dd></div>
                @endif
                <div class="flex justify-between"><dt class="text-ap-muted">Shipping</dt><dd>£{{ number_format((float) ($order->shipping_amount ?? 0), 2) }}</dd></div>
                <div class="flex justify-between font-bold text-ap-navy"><dt>Total</dt><dd>£{{ number_format((float) $order->total, 2) }}</dd></div>
            </dl>
        </div>

        <div class="space-y-6">
            <div class="border border-ap-line bg-ap-white p-6">
                <h2 class="font-display text-xl font-bold text-ap-navy">Delivery</h2>
                <p class="mt-3 text-sm leading-relaxed text-ap-ink whitespace-pre-line">{{ $order->formattedShippingAddress() }}</p>
                @if ($order->shipping_method_label)
                    <p class="mt-3 text-sm text-ap-muted">{{ $order->shipping_method_label }}</p>
                @endif
                @if ($order->royal_mail_tracking_number)
                    <p class="mt-3 text-sm font-semibold text-ap-navy">Tracking: {{ $order->royal_mail_tracking_number }}</p>
                @endif
            </div>
            <div class="border border-ap-line bg-ap-surface p-6">
                <h2 class="font-display text-xl font-bold text-ap-navy">Contact</h2>
                <p class="mt-3 text-sm text-ap-ink">{{ $order->email }}</p>
                @if ($order->phone)
                    <p class="mt-1 text-sm text-ap-muted">{{ $order->phone }}</p>
                @endif
            </div>
            @if (! $order->isPaid() && filled($order->payment_token))
                <a href="{{ route('checkout.pay', ['order' => $order->order_number, 'token' => $order->payment_token]) }}" class="ap-btn">
                    Pay £{{ number_format((float) $order->total, 2) }} now
                </a>
            @endif
        </div>
    </div>
</section>
@endsection
