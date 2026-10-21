@extends('layouts.app')

@section('title', ($activeCategory?->name ?? 'Products').' | Northline')
@section('meta_description', $intro ?: 'Browse Northline vitamins, minerals, and everyday supplements. Clear labels. Tracked UK delivery.')
@section('canonical', $activeCategory ? route('categories.show', $activeCategory) : route('products.index'))

@section('content')
    <section class="border-b border-ap-line bg-ap-navy text-ap-white">
        <div class="ap-shell py-12 lg:py-16">
            <p class="text-xs font-bold tracking-[0.14em] text-ap-teal uppercase">Catalogue</p>
            <h1 class="font-display mt-3 text-4xl font-bold text-ap-white sm:text-5xl">{{ $heading }}</h1>
            @if ($intro)
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/65">{{ $intro }}</p>
            @endif
        </div>
    </section>

    <section class="ap-shell py-10 lg:py-14">
        <div class="mb-8 flex flex-wrap gap-2">
            <a
                href="{{ route('products.index') }}"
                class="rounded-md border px-3 py-2 text-xs font-bold tracking-[0.06em] uppercase {{ $activeCategory ? 'border-ap-line text-ap-navy' : 'border-ap-navy bg-ap-navy text-ap-white' }}"
            >
                All
            </a>
            @foreach ($categories as $category)
                <a
                    href="{{ route('categories.show', $category) }}"
                    class="rounded-md border px-3 py-2 text-xs font-bold tracking-[0.06em] uppercase {{ $activeCategory?->id === $category->id ? 'border-ap-navy bg-ap-navy text-ap-white' : 'border-ap-line text-ap-navy' }}"
                >
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <p class="mb-3 text-sm text-ap-muted">Showing {{ $products->count() }} product(s). Every price is in {{ config('business.currency') }} and includes VAT. Delivery is added at checkout.</p>
        <div class="mb-6 max-w-3xl text-sm leading-relaxed text-ap-muted">
            @include('partials.supplement-notice')
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-3">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="col-span-2 text-ap-muted">No products found in this category.</p>
            @endforelse
        </div>
    </section>
@endsection
