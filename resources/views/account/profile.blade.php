@extends('layouts.app')

@section('title', 'Account Details | Northline')
@section('meta_robots', 'noindex,nofollow')

@section('content')
<section class="ap-shell py-10 md:py-14">
    <a href="{{ route('account.dashboard') }}" class="text-sm font-semibold text-ap-navy underline">← Back to account</a>
    <h1 class="mt-4 font-display text-3xl font-bold text-ap-navy">Account details</h1>
    <p class="mt-2 text-sm text-ap-muted">Update your contact details and default UK shipping address.</p>

    @if (session('status'))
        <p class="mt-6 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">{{ session('status') }}</p>
    @endif

    <form method="post" action="{{ route('account.profile.update') }}" class="mt-8 max-w-2xl space-y-8">
        @csrf
        @method('PUT')

        <div class="border border-ap-line bg-ap-white p-6">
            <h2 class="font-display text-xl font-bold text-ap-navy">Profile</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="name">Full name</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="phone">Phone</label>
                    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                </div>
            </div>
        </div>

        <div class="border border-ap-line bg-ap-white p-6">
            <h2 class="font-display text-xl font-bold text-ap-navy">Default shipping address</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_line1">Address line 1</label>
                    <input id="shipping_line1" name="shipping_line1" value="{{ old('shipping_line1', $user->shipping_line1) }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                </div>
                <div class="sm:col-span-2">
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_line2">Address line 2</label>
                    <input id="shipping_line2" name="shipping_line2" value="{{ old('shipping_line2', $user->shipping_line2) }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_city">Town / city</label>
                    <input id="shipping_city" name="shipping_city" value="{{ old('shipping_city', $user->shipping_city) }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_county">County</label>
                    <input id="shipping_county" name="shipping_county" value="{{ old('shipping_county', $user->shipping_county) }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                </div>
                <div>
                    <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="shipping_postcode">Postcode</label>
                    <input id="shipping_postcode" name="shipping_postcode" value="{{ old('shipping_postcode', $user->shipping_postcode) }}" class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                </div>
            </div>
        </div>

        <div class="border border-ap-line bg-ap-white p-6">
            <h2 class="font-display text-xl font-bold text-ap-navy">Change password</h2>
            <p class="mt-2 text-sm text-ap-muted">Leave blank to keep your current password.</p>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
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
        </div>

        <button type="submit" class="ap-btn">Save changes</button>
    </form>
</section>
@endsection
