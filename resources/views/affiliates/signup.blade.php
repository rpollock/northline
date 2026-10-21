@extends('layouts.app')

@section('title', 'Apply — Affiliate Programme | Northline')
@section('meta_description', 'Apply to the Northline affiliate programme and earn 15% commission on referral sales.')

@section('content')
<section class="ap-shell py-14 md:py-20">
    <div class="mx-auto grid max-w-5xl gap-10 md:grid-cols-[1fr_1.1fr]">
        <div>
            <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal-deep">Affiliate programme</p>
            <h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-ap-navy">Apply to earn {{ number_format($commissionRate, 0) }}%</h1>
            <p class="mt-4 text-sm leading-relaxed text-ap-muted">
                Tell us who you are and where you create. Once approved, you’ll receive a coupon code, referral link, and dashboard login.
            </p>
            <ul class="mt-6 space-y-2 text-sm text-ap-ink">
                <li>• {{ number_format($commissionRate, 0) }}% commission on referred sales</li>
                <li>• Track earnings and code usage after login</li>
                <li>• Already approved? <a href="{{ route('affiliates.login') }}" class="font-semibold text-ap-navy underline">Log in</a></li>
            </ul>
        </div>

        <div class="border border-ap-line bg-ap-white p-6 md:p-8">
            @if (session('status'))
                <p class="mb-5 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">{{ session('status') }}</p>
            @endif

            <form method="post" action="{{ route('affiliates.signup.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="name">Full name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="password">Password</label>
                        <input id="password" type="password" name="password" required minlength="8" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="instagram">Instagram</label>
                    <input id="instagram" name="instagram" value="{{ old('instagram') }}" required placeholder="@yourhandle" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                    @error('instagram') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="tiktok">TikTok</label>
                    <input id="tiktok" name="tiktok" value="{{ old('tiktok') }}" required placeholder="@yourhandle" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                    @error('tiktok') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="ap-btn w-full">Submit application</button>
            </form>
        </div>
    </div>
</section>
@endsection
