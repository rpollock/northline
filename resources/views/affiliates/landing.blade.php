@extends('layouts.app')

@section('title', 'Affiliate Programme | Northline')
@section('meta_description', 'Earn commission promoting Northline vitamins and minerals. Share your link or coupon code and track earnings in your affiliate dashboard.')

@section('content')
<section class="ap-shell py-14 md:py-20">
    <div class="max-w-3xl">
        <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal-deep">Affiliate programme</p>
        <h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-ap-navy md:text-5xl">Earn {{ number_format($commissionRate, 0) }}% on every referral</h1>
        <p class="mt-5 text-base leading-relaxed text-ap-muted md:text-lg">
            Promote Northline to your audience. When someone buys through your unique link or coupon code, you earn <strong class="text-ap-navy">{{ number_format($commissionRate, 0) }}% commission</strong> on that sale.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('affiliates.signup') }}" class="ap-btn">Apply now</a>
            <a href="{{ route('affiliates.login') }}" class="ap-btn-secondary">Affiliate login</a>
        </div>
    </div>

    <div class="mt-14 grid gap-6 md:grid-cols-3">
        <div class="border border-ap-line bg-ap-white p-6">
            <p class="text-xs font-bold tracking-[0.12em] uppercase text-ap-teal-deep">01</p>
            <h2 class="mt-3 font-display text-xl font-bold text-ap-navy">Apply</h2>
            <p class="mt-2 text-sm leading-relaxed text-ap-muted">Share your name, email, Instagram and TikTok. We review applications and approve creators who fit the brand.</p>
        </div>
        <div class="border border-ap-line bg-ap-white p-6">
            <p class="text-xs font-bold tracking-[0.12em] uppercase text-ap-teal-deep">02</p>
            <h2 class="mt-3 font-display text-xl font-bold text-ap-navy">Share</h2>
            <p class="mt-2 text-sm leading-relaxed text-ap-muted">Get your personal coupon code and referral link. Share on Instagram, TikTok, or anywhere your audience shops.</p>
        </div>
        <div class="border border-ap-line bg-ap-white p-6">
            <p class="text-xs font-bold tracking-[0.12em] uppercase text-ap-teal-deep">03</p>
            <h2 class="mt-3 font-display text-xl font-bold text-ap-navy">Earn &amp; track</h2>
            <p class="mt-2 text-sm leading-relaxed text-ap-muted">Log in to see earnings, who used your code, and order totals — updated as referral sales come in.</p>
        </div>
    </div>

    <div class="mt-12 border border-ap-line bg-ap-surface p-6 md:p-8">
        <h2 class="font-display text-2xl font-bold text-ap-navy">Programme benefits</h2>
        <ul class="mt-4 space-y-2 text-sm text-ap-ink">
            <li>• <strong>{{ number_format($commissionRate, 0) }}% commission</strong> on referral sales</li>
            <li>• Unique coupon code + shareable referral link</li>
            <li>• Live dashboard with earnings and referral history</li>
            <li>• Track which customers used your code</li>
        </ul>
        <p class="mt-6 text-xs leading-relaxed text-ap-muted">
            Describe products as food supplements. Do not make medical, weight-loss, or treatment claims. Northline may approve, reject, or suspend accounts at its discretion.
        </p>
    </div>
</section>
@endsection
