@extends('layouts.app')

@section('title', 'Create Account | Northline')
@section('meta_robots', 'noindex,nofollow')

@section('content')
<section class="ap-shell py-14 md:py-20">
    <div class="mx-auto max-w-md border border-ap-line bg-ap-white p-6 md:p-8">
        <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal-deep">Customer account</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-ap-navy">Create account</h1>
        <p class="mt-2 text-sm text-ap-muted">Track orders and save your delivery details for next time.</p>

        <form method="post" action="{{ route('account.register.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="name">Full name</label>
                <input id="name" name="name" value="{{ old('name') }}" required autofocus class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="password">Password</label>
                <input id="password" type="password" name="password" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-bold tracking-wide uppercase text-ap-muted" for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1 w-full rounded-md border border-ap-line px-3 py-2.5">
            </div>
            <button type="submit" class="ap-btn w-full">Create account</button>
        </form>

        <p class="mt-5 text-center text-sm text-ap-muted">
            Already have an account?
            <a href="{{ route('account.login') }}" class="font-semibold text-ap-navy underline">Log in</a>
        </p>
    </div>
</section>
@endsection
