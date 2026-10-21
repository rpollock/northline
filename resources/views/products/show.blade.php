@extends('layouts.app')

@section('title', $product->seo_title ?: ($product->name.' | Northline'))
@section('meta_description', $product->seo_description ?: $product->summary)
@section('canonical', route('products.show', $product))
@section('og_type', 'product')
@section('og_image', $product->imageSrc() ?: asset('images/og.svg'))

@push('jsonld')
    @include('partials.jsonld-product', ['product' => $product])
@endpush

@section('content')
    <section class="ap-shell py-10 lg:py-16" data-ap-pdp>
        @if (isset($variantOptions) && $variantOptions->count() > 1)
            <script type="application/json" data-ap-pdp-variants>{!! json_encode($variantOptions, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
        <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="relative self-start overflow-hidden rounded-[1.4rem] border border-ap-line bg-ap-surface lg:sticky lg:top-24">
                <span class="ap-badge ap-badge-category">{{ $product->categoryBadge() }}</span>
                <span class="ap-badge ap-badge-bestseller" data-ap-pdp-bestseller @unless ($product->is_bestseller) hidden @endunless>Best seller</span>
                @if ($product->imageSrc())
                    <img
                        src="{{ $product->imageSrc() }}"
                        alt="{{ $product->image_alt ?: $product->name }}"
                        class="aspect-square w-full object-contain p-6 sm:p-8"
                        data-ap-pdp-image
                    >
                @endif
            </div>

            <div>
                <p class="text-xs font-bold tracking-[0.14em] text-ap-muted uppercase">
                    <a href="{{ route('categories.show', $product->category) }}" class="hover:text-ap-navy">
                        {{ $product->category->name }}
                    </a>
                </p>
                <h1 class="font-display mt-3 text-4xl font-bold text-ap-navy sm:text-5xl">{{ $product->familyTitle() }}</h1>
                <p class="mt-4 text-2xl font-bold text-ap-navy" data-ap-pdp-price>{{ $product->formattedPrice() }}</p>
                <p class="mt-1 text-xs font-semibold tracking-wide text-ap-muted uppercase">{{ config('business.currency') }} · price includes VAT · delivery shown at checkout</p>
                <p class="mt-6 text-base leading-relaxed text-ap-muted">{{ $product->seo_description ?: $product->summary }}</p>

                @if (isset($strengths) && $strengths->count() > 1)
                    <div class="mt-8">
                        <p class="text-xs font-bold tracking-wide uppercase text-ap-muted" id="ap-strength-label">Strength</p>
                        <div class="ap-variant-list mt-3" role="group" aria-labelledby="ap-strength-label">
                            @foreach ($strengths as $option)
                                @php $label = $option->strengthLabel($strengths); @endphp
                                <button
                                    type="button"
                                    class="ap-variant{{ $option->is($product) ? ' is-active' : '' }}"
                                    data-ap-pdp-variant
                                    data-slug="{{ $option->slug }}"
                                    aria-pressed="{{ $option->is($product) ? 'true' : 'false' }}"
                                >
                                    {{ $label ?? $option->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8 flex flex-wrap items-end gap-3" data-ap-pdp-form>
                    @csrf
                    <div>
                        <label for="quantity" class="text-xs font-bold tracking-wide uppercase text-ap-muted">Qty</label>
                        <input id="quantity" type="number" name="quantity" value="1" min="1" max="99" class="mt-1 block w-20 rounded-md border border-ap-line px-3 py-2.5">
                    </div>
                    <button type="submit" class="ap-btn">Add to basket</button>
                    <a href="{{ route('contact') }}" class="ap-btn-secondary">Enquire</a>
                </form>

                <div class="mt-10 rounded-[1.4rem] border border-ap-line bg-ap-surface p-5 text-sm leading-relaxed text-ap-muted">
                    @include('partials.supplement-notice')
                    <p class="mt-3">Store closed, in a cool dry place, away from direct sunlight.</p>
                    <p class="mt-3">Delivery is <strong class="text-ap-navy">Royal Mail Special Delivery Guaranteed by 1pm</strong>. Order before <strong class="text-ap-navy">4pm</strong> on a working day for same-day dispatch. See the <a class="underline" href="{{ route('policies.show', 'shipping') }}">shipping policy</a>.</p>
                    <p class="mt-3">Ordering means you accept our <a class="underline" href="{{ route('policies.show', 'terms') }}">terms and conditions</a>, including payment in full in GBP, and our <a class="underline" href="{{ route('policies.show', 'returns') }}">returns policy</a>.</p>
                </div>
            </div>
        </div>

        @if (filled($product->description))
            <div class="ap-richtext mt-12 max-w-4xl lg:mt-16">
                {!! $product->description !!}
            </div>
        @endif

        @if ($related->isNotEmpty())
            <div class="mt-20">
                <h2 class="font-display text-3xl font-bold text-ap-navy">Related products</h2>
                <div class="mt-8 grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
                    @foreach ($related as $item)
                        @include('partials.product-card', ['product' => $item])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
