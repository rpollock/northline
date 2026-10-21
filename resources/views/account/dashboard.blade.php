@extends('layouts.app')

@section('title', 'My Account | Northline')
@section('meta_robots', 'noindex,nofollow')

@section('content')
<section class="ap-shell py-10 md:py-14">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal-deep">My account</p>
            <h1 class="mt-2 font-display text-3xl font-bold text-ap-navy md:text-4xl">Hello, {{ $user->name }}</h1>
            <p class="mt-2 text-sm text-ap-muted">{{ $user->email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('account.profile') }}" class="ap-btn-secondary text-xs! px-4! py-2.5!">Account details</a>
            <form method="post" action="{{ route('account.logout') }}">
                @csrf
                <button type="submit" class="ap-btn-secondary text-xs! px-4! py-2.5!">Log out</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <p class="mt-6 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">{{ session('status') }}</p>
    @endif

    <div class="mt-10">
        <h2 class="font-display text-2xl font-bold text-ap-navy">Order history</h2>
        <div class="mt-4 overflow-x-auto border border-ap-line">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-ap-navy text-ap-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Order</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Items</th>
                        <th class="px-4 py-3 font-semibold">Total</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="bg-ap-white">
                    @forelse ($orders as $order)
                        <tr class="border-t border-ap-line">
                            <td class="px-4 py-3 font-semibold text-ap-navy">{{ $order->order_number }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $order->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $order->items_count }}</td>
                            <td class="px-4 py-3">£{{ number_format((float) $order->total, 2) }}</td>
                            <td class="px-4 py-3 capitalize">{{ $order->status }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('account.orders.show', $order) }}" class="font-semibold text-ap-navy underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-ap-muted">
                                No orders yet.
                                <a href="{{ route('products.index') }}" class="font-semibold text-ap-navy underline">Browse products</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</section>
@endsection
