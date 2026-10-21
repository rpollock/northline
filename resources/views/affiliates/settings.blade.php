@extends('layouts.app')

@section('title', 'Affiliate Settings | Northline')
@section('meta_robots', 'noindex,nofollow')

@section('content')
<section class="ap-shell py-10 md:py-14">
    <a href="{{ route('affiliates.dashboard') }}" class="text-sm font-semibold text-ap-navy underline">← Back to dashboard</a>
    <h1 class="mt-4 font-display text-3xl font-bold text-ap-navy">Account settings</h1>
    <p class="mt-2 text-sm text-ap-muted">Update your profile, social handles, and password.</p>

    @if (session('status'))
        <p class="mt-6 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">{{ session('status') }}</p>
    @endif

    <form method="post" action="{{ route('affiliates.settings.update') }}" class="mt-8 max-w-xl space-y-6">
        @csrf
        @method('PUT')

        <div class="border border-ap-line bg-ap-white p-6 space-y-4">
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $affiliate->name) }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $affiliate->email) }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="instagram">Instagram</label>
                <input id="instagram" name="instagram" value="{{ old('instagram', $affiliate->instagram) }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('instagram') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="tiktok">TikTok</label>
                <input id="tiktok" name="tiktok" value="{{ old('tiktok', $affiliate->tiktok) }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('tiktok') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="border border-ap-line bg-ap-white p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-ap-navy">Change password</h2>
            <p class="text-sm text-ap-muted">Leave blank to keep your current password.</p>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="password">New password</label>
                <input id="password" type="password" name="password" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
            </div>
        </div>

        <p class="text-sm text-ap-muted">
            Coupon code <strong class="text-ap-navy">{{ $affiliate->code }}</strong> is managed by Northline — contact us if you need it changed.
        </p>

        <button type="submit" class="ap-btn">Save settings</button>
    </form>
</section>
@endsection
