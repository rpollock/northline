@extends('layouts.app')

@section('title', 'Affiliate Dashboard | Northline')

@section('content')
<section class="ap-shell py-10 md:py-14">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal-deep">Affiliate dashboard</p>
            <h1 class="mt-2 font-display text-3xl font-bold text-ap-navy md:text-4xl">Welcome, {{ $affiliate->name }}</h1>
            <p class="mt-2 text-sm text-ap-muted">Track commission, coupon usage, and referral performance.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('affiliates.settings') }}" class="ap-btn-secondary text-xs! px-4! py-2.5!">Account settings</a>
            <form method="post" action="{{ route('affiliates.logout') }}">
                @csrf
                <button type="submit" class="ap-btn-secondary text-xs! px-4! py-2.5!">Log out</button>
            </form>
        </div>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="border border-ap-line bg-ap-white p-5">
            <p class="text-xs font-bold tracking-wide uppercase text-ap-muted">Total earned</p>
            <p class="mt-2 font-display text-3xl font-bold text-ap-navy">£{{ number_format($earned, 2) }}</p>
        </div>
        <div class="border border-ap-line bg-ap-white p-5">
            <p class="text-xs font-bold tracking-wide uppercase text-ap-muted">Pending payout</p>
            <p class="mt-2 font-display text-3xl font-bold text-ap-navy">£{{ number_format($pendingPayout, 2) }}</p>
        </div>
        <div class="border border-ap-line bg-ap-white p-5">
            <p class="text-xs font-bold tracking-wide uppercase text-ap-muted">Paid out</p>
            <p class="mt-2 font-display text-3xl font-bold text-ap-navy">£{{ number_format($paid, 2) }}</p>
        </div>
        <div class="border border-ap-line bg-ap-white p-5">
            <p class="text-xs font-bold tracking-wide uppercase text-ap-muted">Referral orders</p>
            <p class="mt-2 font-display text-3xl font-bold text-ap-navy">{{ $count }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="border border-ap-line bg-ap-surface p-6">
            <h2 class="font-display text-xl font-bold text-ap-navy">Your coupon code</h2>
            <p class="mt-3 font-mono text-2xl font-bold tracking-wider text-ap-navy">{{ $affiliate->code }}</p>
            <p class="mt-2 text-sm text-ap-muted">Customers enter this at checkout. You earn {{ number_format((float) $affiliate->commission_rate, 0) }}% of the order subtotal.</p>
        </div>
        <div class="border border-ap-line bg-ap-surface p-6">
            <h2 class="font-display text-xl font-bold text-ap-navy">Your referral link</h2>
            <p class="mt-3 break-all text-sm font-semibold text-ap-navy">{{ $affiliate->referralLink() }}</p>
            <p class="mt-2 text-sm text-ap-muted">Share this link — it applies your code automatically on the store.</p>
        </div>
    </div>

    <div class="mt-10">
        <h2 class="font-display text-2xl font-bold text-ap-navy">Who used your code</h2>
        <div class="mt-4 overflow-x-auto border border-ap-line">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-ap-navy text-ap-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Customer</th>
                        <th class="px-4 py-3 font-semibold">Order</th>
                        <th class="px-4 py-3 font-semibold">Total</th>
                        <th class="px-4 py-3 font-semibold">Commission</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-ap-white">
                    @forelse ($referrals as $referral)
                        <tr class="border-t border-ap-line">
                            <td class="px-4 py-3 whitespace-nowrap">{{ optional($referral->occurred_at)->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-ap-navy">{{ $referral->customer_name ?: 'Customer' }}</div>
                                <div class="text-xs text-ap-muted">{{ $referral->maskedEmail() }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $referral->shopify_order_name ?: ($referral->order?->order_number ?: '—') }}</td>
                            <td class="px-4 py-3">£{{ number_format((float) $referral->order_total, 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-ap-navy">£{{ number_format((float) $referral->commission_amount, 2) }}</td>
                            <td class="px-4 py-3 capitalize">{{ $referral->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-ap-muted">No referral sales yet. Share your link or code to get started.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $referrals->links() }}</div>
    </div>
</section>
@endsection
