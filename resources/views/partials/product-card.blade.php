@php
    /** @var \App\Models\Product $product */
@endphp

<a href="{{ route('products.show', $product) }}" class="ap-card group block transition hover:-translate-y-0.5 hover:shadow-[0_1.5rem_3rem_rgba(11,20,36,0.08)]">
    <div class="relative aspect-square bg-ap-surface p-5">
        <span class="ap-badge ap-badge-category">{{ $product->categoryBadge() }}</span>
        @if ($product->is_bestseller)
            <span class="ap-badge ap-badge-bestseller">Best seller</span>
        @endif

        @if ($product->imageSrc())
            <img
                src="{{ $product->imageSrc() }}"
                alt="{{ $product->image_alt ?: $product->name }}"
                class="h-full w-full object-contain transition duration-300 group-hover:scale-[1.03]"
                loading="lazy"
            >
        @else
            <div class="flex h-full items-center justify-center text-sm font-semibold tracking-wide text-ap-muted uppercase">
                {{ $product->name }}
            </div>
        @endif
    </div>

    <div class="space-y-2 border-t border-ap-line p-3 sm:p-4">
        <h3 class="font-display text-base font-bold leading-tight text-ap-navy sm:text-lg">{{ $product->listingTitle() }}</h3>
        @if (filled($product->seo_description))
            <p class="line-clamp-3 text-sm leading-relaxed text-ap-muted">{{ $product->seo_description }}</p>
        @endif
        <p class="text-sm font-semibold text-ap-navy">{{ $product->listingPriceLabel() }} <span class="font-normal text-ap-muted">incl. VAT</span></p>
    </div>
</a>
