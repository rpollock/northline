@extends('layouts.app')

@section('title', 'Account Login | Northline')
@section('meta_robots', 'noindex,nofollow')

@section('content')
<section class="ap-shell py-14 md:py-20">
    <div class="mx-auto max-w-md border border-ap-line bg-ap-white p-6 md:p-8">
        <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal-deep">Customer account</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-ap-navy">Log in</h1>
        <p class="mt-2 text-sm text-ap-muted">View orders, save your address, and check out faster next time.</p>

        @if (session('status'))
            <p class="mt-4 rounded-md border border-ap-teal/40 bg-ap-teal/10 px-3 py-2 text-sm text-ap-navy">{{ session('status') }}</p>
        @endif

        <form method="post" action="{{ route('account.login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="password">Password</label>
                <input id="password" type="password" name="password" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
            </div>
            <label class="flex items-center gap-2 text-sm text-ap-muted">
                <input type="checkbox" name="remember" value="1" class="rounded border-ap-line">
                Remember me
            </label>
            <button type="submit" class="ap-btn w-full">Log in</button>
        </form>

        <p class="mt-5 text-center text-sm text-ap-muted">
            New here?
            <a href="{{ route('account.register') }}" class="font-semibold text-ap-navy underline">Create an account</a>
        </p>
        <p class="mt-3 text-center text-sm text-ap-muted">
            Affiliate?
            <a href="{{ route('affiliates.login') }}" class="font-semibold text-ap-navy underline">Affiliate login</a>
        </p>
    </div>
</section>
@endsection
