@php
    $heroSlides = [
        [
            'heading' => 'VITAMIN C',
            'copy' => '500mg and 1000mg tablets, with the strength printed on the label.',
            'button_label' => 'Shop Vitamin C',
            'button_url' => route('products.show', 'vitamin-c'),
            'image' => asset('images/products/vitamin-c.svg'),
            'image_alt' => 'Northline Vitamin C tablets',
            'side_heading' => 'DAILY VITAMINS',
            'side_copy' => 'Choose a strength on the product page before you add it to the basket.',
            'secondary_label' => 'View catalogue',
            'secondary_url' => route('products.index'),
            'formula_note' => 'From £7.49',
            'accent' => '#1EC98D',
        ],
        [
            'heading' => 'MAGNESIUM',
            'copy' => 'Magnesium glycinate capsules in 200mg and 400mg.',
            'button_label' => 'Shop magnesium',
            'button_url' => route('products.show', 'magnesium-glycinate'),
            'image' => asset('images/products/magnesium.svg'),
            'image_alt' => 'Northline magnesium capsules',
            'side_heading' => 'MINERALS',
            'side_copy' => 'A simple mineral with the amount shown on the bottle.',
            'secondary_label' => 'View catalogue',
            'secondary_url' => route('products.index'),
            'formula_note' => 'From £12.99',
            'accent' => '#3D6FE0',
        ],
        [
            'heading' => 'THE DAILY RANGE',
            'copy' => 'Vitamins, minerals, and everyday supplements with tracked UK delivery.',
            'button_label' => 'Shop all products',
            'button_url' => route('products.index'),
            'image' => asset('images/og.svg'),
            'image_alt' => 'Northline daily range',
            'side_heading' => 'NORTHLINE',
            'side_copy' => 'Clear labels, a short catalogue, and Royal Mail Special Delivery.',
            'secondary_label' => 'Contact support',
            'secondary_url' => route('contact'),
            'formula_note' => 'Explore the range',
            'accent' => '#24466D',
        ],
    ];
@endphp

<section
    class="ap-hero"
    data-ap-hero
    data-autoplay="true"
    data-autoplay-seconds="6"
>
    <div class="ap-hero__navline ap-shell">
        <span>NORTHLINE — EVERYDAY VITAMINS &amp; MINERALS, UK</span>
        <span>{{ count($heroSlides) }} featured products</span>
    </div>

    <div class="ap-hero__viewport">
        @foreach ($heroSlides as $index => $slide)
            <article
                class="ap-hero__stage ap-shell{{ $index === 0 ? ' is-active' : '' }}"
                data-ap-hero-slide
                aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                @if ($index !== 0) hidden @endif
                style="--ap-slide-accent: {{ $slide['accent'] }};"
            >
                <div class="ap-hero__copy">
                    <span class="ap-hero__number">0{{ $index + 1 }} / 0{{ count($heroSlides) }}</span>
                    @if ($index === 0)
                        <h1 class="ap-hero__title">{{ $slide['heading'] }}</h1>
                    @else
                        <h2 class="ap-hero__title">{{ $slide['heading'] }}</h2>
                    @endif
                    <p class="ap-hero__intro">{{ $slide['copy'] }}</p>
                    <a class="ap-hero__cta" href="{{ $slide['button_url'] }}">
                        <span>{{ $slide['button_label'] }}</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>

                <div class="ap-hero__media">
                    <img
                        src="{{ $slide['image'] }}"
                        alt="{{ $slide['image_alt'] }}"
                        class="ap-hero__image"
                        @if ($index === 0) loading="eager" @else loading="lazy" @endif
                    >
                </div>

                <aside class="ap-hero__side">
                    <span class="ap-hero__kicker">{{ $slide['side_heading'] }}</span>
                    <p>{{ $slide['side_copy'] }}</p>
                    <p class="ap-hero__formula">{{ $slide['formula_note'] }}</p>
                    <a href="{{ $slide['secondary_url'] }}">{{ $slide['secondary_label'] }} →</a>
                </aside>
            </article>
        @endforeach
    </div>

    <div class="ap-hero__controls ap-shell">
        <div class="ap-hero__arrows">
            <button type="button" data-ap-hero-prev aria-label="Previous slide">←</button>
            <button type="button" data-ap-hero-next aria-label="Next slide">→</button>
        </div>
        <div class="ap-hero__dots" role="tablist" aria-label="Choose a slide">
            @foreach ($heroSlides as $index => $slide)
                <button
                    type="button"
                    data-ap-hero-dot
                    class="{{ $index === 0 ? 'is-active' : '' }}"
                    aria-label="Show slide {{ $index + 1 }}"
                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                ></button>
            @endforeach
        </div>
    </div>

    <div class="ap-hero__ticker" aria-label="Product standards">
        <div class="ap-hero__ticker-track">
            <span>Clear specifications <b>✦</b></span>
            <span>Tracked delivery <b>✦</b></span>
            <span>Clear labelling <b>✦</b></span>
        </div>
    </div>
</section>
