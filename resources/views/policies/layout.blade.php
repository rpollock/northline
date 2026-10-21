@extends('layouts.app')

@section('title', $title.' | Northline')
@section('meta_description', $title.' for Northline orders, delivery and payments.')
@section('canonical', url()->current())

@section('content')
    <section class="border-b border-ap-line bg-ap-navy text-ap-white">
        <div class="ap-shell py-12 lg:py-16">
            <p class="text-xs font-bold tracking-[0.14em] text-ap-teal uppercase">Policies</p>
            <h1 class="font-display mt-3 text-4xl font-bold text-ap-white sm:text-5xl">{{ $title }}</h1>
            <p class="mt-4 text-sm text-white/65">Last updated: {{ $business['policies_updated'] }}</p>
        </div>
    </section>

    <section class="ap-shell grid gap-10 py-12 lg:grid-cols-[1fr_18rem] lg:py-16">
        <article class="ap-richtext max-w-3xl">
            @yield('policy')
        </article>
        <aside class="h-fit space-y-6 rounded-[1.4rem] border border-ap-line bg-ap-surface p-6 text-sm text-ap-muted">
            <div>
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-navy">Policies</p>
                <ul class="mt-3 space-y-2">
                    @foreach (\App\Http\Controllers\PolicyController::POLICIES as $slug => $label)
                        <li><a href="{{ route('policies.show', $slug) }}" class="{{ request()->is('policies/'.$slug) ? 'font-bold text-ap-navy' : 'hover:text-ap-navy' }}">{{ $label }}</a></li>
                    @endforeach
                    <li><a href="{{ route('contact') }}" class="hover:text-ap-navy">Contact us</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-navy">Business details</p>
                <div class="mt-3">@include('partials.business-details')</div>
            </div>
        </aside>
    </section>
@endsection
