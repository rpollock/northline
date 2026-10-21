@extends('layouts.app')

@section('title', 'Affiliate Login | Northline')

@section('content')
<section class="ap-shell py-14 md:py-20">
    <div class="mx-auto max-w-md border border-ap-line bg-ap-white p-6 md:p-8">
        <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal-deep">Affiliates</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-ap-navy">Log in</h1>
        <p class="mt-2 text-sm text-ap-muted">View your earnings, referral link, and who has used your code.</p>

        <form method="post" action="{{ route('affiliates.login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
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
            Not an affiliate yet? <a href="{{ route('affiliates.signup') }}" class="font-semibold text-ap-navy underline">Apply here</a>
        </p>
    </div>
</section>
@endsection
