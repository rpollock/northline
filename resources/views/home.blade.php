@extends('layouts.app')

@section('title', 'Northline | Everyday vitamins')
@section('meta_description', 'Northline sells everyday vitamins and minerals with clear labels and tracked UK delivery.')
@section('canonical', route('home'))
@section('og_type', 'website')
@section('og_image', asset('images/og.svg'))

@push('jsonld')
    @include('partials.jsonld-organization')
@endpush

@section('content')

    @include('partials.hero')

    {{-- PRODUCT CATALOGUE — shop by goal --}}
    <section class="ap-home-shop">
        <div class="ap-shell">
            <header class="ap-home-shop__header">
                <div>
                    <p class="ap-home-eyebrow">Product catalogue</p>
                    <h2 class="ap-home-title">Everyday products, clearly labelled</h2>
                </div>
                <a href="{{ route('products.index') }}" class="ap-home-text-link">
                    View all products <span aria-hidden="true">↗</span>
                </a>
            </header>

            <div class="ap-home-shop__grid">
                <a href="{{ route('products.show', 'vitamin-c') }}" class="ap-home-shop-card">
                    <div class="ap-home-shop-card__topline">
                        <span>01</span>
                        <span>Daily vitamins</span>
                    </div>
                    <div class="ap-home-shop-card__media">
                        <img src="{{ asset('images/products/vitamin-c.svg') }}" alt="Vitamin C tablets" loading="lazy">
                    </div>
                    <div class="ap-home-shop-card__content">
                        <div>
                            <h3>Vitamin C</h3>
                            <p>500mg and 1000mg tablets, with the strength on the label.</p>
                        </div>
                        <span class="ap-home-shop-card__button">Shop now <b aria-hidden="true">→</b></span>
                    </div>
                </a>

                <a href="{{ route('products.show', 'magnesium-glycinate') }}" class="ap-home-shop-card">
                    <div class="ap-home-shop-card__topline">
                        <span>02</span>
                        <span>Minerals</span>
                    </div>
                    <div class="ap-home-shop-card__media">
                        <img src="{{ asset('images/products/magnesium.svg') }}" alt="Magnesium capsules" loading="lazy">
                    </div>
                    <div class="ap-home-shop-card__content">
                        <div>
                            <h3>Magnesium glycinate</h3>
                            <p>200mg and 400mg capsules for a simple daily mineral.</p>
                        </div>
                        <span class="ap-home-shop-card__button">Shop now <b aria-hidden="true">→</b></span>
                    </div>
                </a>

                <a href="{{ route('products.index') }}" class="ap-home-shop-card">
                    <div class="ap-home-shop-card__topline">
                        <span>03</span>
                        <span>Catalogue</span>
                    </div>
                    <div class="ap-home-shop-card__media">
                        <img src="{{ asset('images/products/multivitamin.svg') }}" alt="Northline catalogue" loading="lazy">
                    </div>
                    <div class="ap-home-shop-card__content">
                        <div>
                            <h3>The full range</h3>
                            <p>Vitamins, minerals, omega-3, and a daily multivitamin.</p>
                        </div>
                        <span class="ap-home-shop-card__button">Shop now <b aria-hidden="true">→</b></span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- THE APEX STANDARD — benefits --}}
    <section class="ap-home-benefits">
        <div class="ap-shell">
            <header class="ap-home-section-header ap-home-section-header--center">
                <p class="ap-home-eyebrow">The Northline standard</p>
                <h2 class="ap-home-title">Straightforward from product to delivery</h2>
                <p class="ap-home-copy">A short catalogue, clear labels, and tracked UK delivery.</p>
            </header>

            <div class="ap-home-benefits__grid">
                <article class="ap-home-benefit-card">
                    <div class="ap-home-benefit-card__icon" aria-hidden="true">01</div>
                    <h3>Clear specifications</h3>
                    <p>Product presentation and ordering information shown without unnecessary complexity.</p>
                </article>
                <article class="ap-home-benefit-card">
                    <div class="ap-home-benefit-card__icon" aria-hidden="true">02</div>
                    <h3>Secure fulfilment</h3>
                    <p>Royal Mail Special Delivery Guaranteed by 1pm. Order before 4pm for same-day dispatch.</p>
                </article>
                <article class="ap-home-benefit-card">
                    <div class="ap-home-benefit-card__icon" aria-hidden="true">03</div>
                    <h3>Responsive support</h3>
                    <p>Clear assistance before and after ordering from a focused support team.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- Featured research products --}}
    <section class="ap-home-featured">
        <div class="ap-shell">
            <header class="ap-home-section-header">
                <div>
                    <h2 class="ap-home-title ap-home-title--sm">Featured products</h2>
                    <p class="ap-home-copy">Browse the current Northline range and check the label details before you order.</p>
                </div>
                <a href="{{ route('products.index') }}" class="ap-btn-secondary">View all</a>
            </header>

            <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
                @foreach ($featured as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    {{-- OUR APPROACH — story --}}
    <section class="ap-home-story">
        <div class="ap-shell ap-home-story__layout">
            <div class="ap-home-story__media" aria-hidden="true">
                <div class="ap-lab-visual">
                    <span class="ap-lab-visual__index">01 / Formulation</span>
                    <div class="ap-lab-visual__vial">
                        <span>Northline</span>
                        <strong>Daily<br>range</strong>
                    </div>
                    <span class="ap-lab-visual__note">Transparent by design</span>
                </div>
            </div>
            <div class="ap-home-story__content">
                <p class="ap-home-eyebrow ap-home-eyebrow--light">Our approach</p>
                <h2 class="ap-home-title ap-home-title--light">A calmer way to order everyday supplements</h2>
                <p class="ap-home-copy ap-home-copy--light">
                    Northline keeps the catalogue short. Each product shows what is in the bottle, and checkout emails a payment link before we dispatch.
                </p>
                <ul class="ap-home-checklist">
                    <li>Vitamins, minerals, and daily extras</li>
                    <li>Strength and quantity on the label</li>
                    <li>Tracked UK delivery</li>
                </ul>
                <a href="{{ route('contact') }}" class="ap-btn-on-dark mt-8">Read our standards</a>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="ap-home-testimonials">
        <div class="ap-shell">
            <header class="ap-home-section-header">
                <p class="ap-home-eyebrow ap-home-eyebrow--light">Customer service</p>
                <h2 class="ap-home-title ap-home-title--light ap-home-title--sm">A professional ordering experience</h2>
            </header>
            <div class="ap-home-testimonials__grid">
                <article class="ap-home-quote">
                    <div class="ap-home-stars" aria-label="5 out of 5 stars">★★★★★</div>
                    <blockquote>“The product information was clear and the ordering process was straightforward.”</blockquote>
                    <cite>Verified customer</cite>
                </article>
                <article class="ap-home-quote">
                    <div class="ap-home-stars" aria-label="5 out of 5 stars">★★★★★</div>
                    <blockquote>“Dispatch updates were prompt and the package arrived professionally presented.”</blockquote>
                    <cite>Verified customer</cite>
                </article>
                <article class="ap-home-quote">
                    <div class="ap-home-stars" aria-label="5 out of 5 stars">★★★★★</div>
                    <blockquote>“Support answered my ordering question quickly and clearly.”</blockquote>
                    <cite>Verified customer</cite>
                </article>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="ap-home-faq">
        <div class="ap-shell">
            <header class="ap-home-section-header ap-home-section-header--center">
                <p class="ap-home-eyebrow">Ordering information</p>
                <h2 class="ap-home-title ap-home-title--sm">Frequently asked questions</h2>
            </header>

            <div class="ap-home-faq__list">
                <details class="ap-home-faq__item">
                    <summary>Are these medicines?</summary>
                    <div class="ap-home-faq__answer">
                        <p>No. These are food supplements. They are not medicines and they are not a substitute for a varied diet or professional advice.</p>
                    </div>
                </details>
                <details class="ap-home-faq__item">
                    <summary>How are orders dispatched?</summary>
                    <div class="ap-home-faq__answer">
                        <p>All orders are shipped with Royal Mail Special Delivery Guaranteed by 1pm. Order before 4pm on working days for same-day dispatch. Packing is discreet and includes tracking.</p>
                    </div>
                </details>
                <details class="ap-home-faq__item">
                    <summary>Where can I see what is in the bottle?</summary>
                    <div class="ap-home-faq__answer">
                        <p>Each product page lists the strength and how many tablets, capsules, or softgels are in the pack.</p>
                    </div>
                </details>
            </div>
        </div>
    </section>

    {{-- News --}}
    @if (isset($news) && $news->isNotEmpty())
        <section class="ap-home-news">
            <div class="ap-shell">
                <header class="ap-home-section-header">
                    <div>
                        <p class="ap-home-eyebrow">News</p>
                        <h2 class="ap-home-title ap-home-title--sm">Latest from Northline</h2>
                        <p class="ap-home-copy">Catalogue notes, labelling guides, and delivery updates.</p>
                    </div>
                    <a href="{{ route('news.index') }}" class="ap-btn-secondary">View all news</a>
                </header>

                <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($news as $article)
                        @include('partials.news-card', ['article' => $article])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Newsletter --}}
    <section class="ap-home-newsletter" id="newsletter">
        <div class="ap-shell ap-home-newsletter__inner">
            <div>
                <h2 class="ap-home-title ap-home-title--sm ap-home-title--light">Product and stock updates</h2>
                <p class="ap-home-copy ap-home-copy--light mt-3">
                    Catalogue updates and a one-time 10% code for your first order.
                </p>
            </div>

            @if (session('newsletter_status'))
                <p class="rounded-md border border-ap-teal/40 bg-ap-teal/15 px-4 py-3 text-sm text-ap-white">
                    {{ session('newsletter_status') }}
                </p>
            @endif

            <form method="POST" action="{{ route('newsletter.store') }}" class="ap-home-newsletter__form">
                @csrf
                <input type="hidden" name="source" value="homepage-newsletter">
                <label class="sr-only" for="newsletter-email">Email</label>
                <input
                    id="newsletter-email"
                    type="email"
                    name="email"
                    required
                    placeholder="Email address"
                    class="ap-home-newsletter__input"
                    value="{{ old('email') }}"
                >
                <button type="submit" class="ap-btn">Subscribe</button>
            </form>
            @error('email')
                <p class="text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>
    </section>

    {{-- Research disclaimer --}}
    <aside class="ap-home-disclaimer" aria-label="Product disclaimer">
        <div class="ap-shell">
            <p>
                Food supplements are not medicines and are not a substitute for a varied diet. Northline does not provide medical advice.
            </p>
        </div>
    </aside>
@endsection
