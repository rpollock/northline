<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo-head')
    @include('partials.google-tags')
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    @include('partials.google-tags-body')
    @if (request()->routeIs('checkout.success', 'checkout.show', 'checkout.pay'))
        @include('partials.evora-storefront-header')
    @endif
    @unless (request()->routeIs('checkout.show', 'cart.show', 'checkout.success', 'checkout.pay'))
    <div class="bg-ap-navy text-ap-white">
        <p class="ap-shell py-2 text-center text-[0.7rem] font-semibold tracking-[0.12em] uppercase">
            Secure ordering · Royal Mail Special Delivery by 1pm · Order before 4pm
        </p>
    </div>

    <header class="ap-header" data-ap-header>
        <input type="checkbox" id="ap-nav-toggle" class="ap-header__toggle" data-ap-nav-toggle>
        <label for="ap-nav-toggle" class="ap-header__scrim" aria-hidden="true"></label>
        <div class="ap-shell ap-header__bar">
            <a href="{{ rtrim((string) config('services.catalogue.url'), '/') ?: route('home') }}" class="ap-header__logo">
                <span class="ap-header__mark" aria-hidden="true"></span>
                Evora
            </a>

            <nav id="site-nav" class="ap-header__nav" data-ap-nav aria-label="Primary">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('news.index') }}">News</a>
                <a href="{{ route('affiliates.landing') }}">Affiliates</a>
                <a href="{{ route('contact') }}">Contact</a>
                @auth
                    <a href="{{ route('account.dashboard') }}" class="ap-header__nav-account">Account</a>
                @else
                    <a href="{{ route('account.login') }}" class="ap-header__nav-account">Log in</a>
                @endauth
            </nav>

            <div class="ap-header__actions">
                @auth
                    <a href="{{ route('account.dashboard') }}" class="ap-header__account">Account</a>
                @else
                    <a href="{{ route('account.login') }}" class="ap-header__account">Log in</a>
                @endauth
                <a href="{{ route('cart.show') }}" class="ap-header__basket">
                    Basket
                    @if (($cartCount ?? 0) > 0)
                        <span class="ap-header__count">{{ $cartCount }}</span>
                    @endif
                </a>
                <label for="ap-nav-toggle" class="ap-header__menu" aria-controls="site-nav" aria-expanded="false">
                    <span class="sr-only">Menu</span>
                    <svg class="ap-header__icon ap-header__icon--open" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 7h14M5 12h14M5 17h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <svg class="ap-header__icon ap-header__icon--close" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 7l10 10M17 7L7 17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </label>
            </div>
        </div>
    </header>
    @endunless

    <main class="flex-1" id="main-content">
        @yield('content')
    </main>

    @if (request()->routeIs('checkout.success', 'checkout.show', 'checkout.pay'))
        @include('partials.evora-storefront-footer')
    @endif
    @unless (request()->routeIs('cart.show', 'checkout.success', 'checkout.show', 'checkout.pay'))
    <footer class="mt-20 border-t border-ap-line bg-ap-navy text-ap-white">
        <div class="ap-shell grid gap-10 py-14 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
            <div>
                <p class="font-display text-3xl font-bold text-ap-white">Evora</p>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-white/65">
                    Everyday vitamins and minerals with clear labels and tracked UK delivery.
                </p>
                <div class="mt-5 text-sm text-white/65 [&_a]:hover:text-white">
                    @include('partials.business-details')
                </div>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Policies</p>
                <ul class="mt-4 space-y-2 text-sm text-white/75">
                    @foreach (\App\Http\Controllers\PolicyController::POLICIES as $slug => $label)
                        <li><a href="{{ route('policies.show', $slug) }}" class="hover:text-white">{{ $label }}</a></li>
                    @endforeach
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact us</a></li>
                </ul>
                <p class="mt-4 text-xs text-white/45">All prices in {{ config('business.currency') }} ({{ config('business.currency_symbol') }}).</p>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Explore</p>
                <ul class="mt-4 space-y-2 text-sm text-white/75">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white">All products</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-white">News</a></li>
                    <li><a href="{{ route('categories.show', 'daily-vitamins') }}" class="hover:text-white">Daily vitamins</a></li>
                    <li><a href="{{ route('categories.show', 'minerals') }}" class="hover:text-white">Minerals</a></li>
                    <li><a href="{{ route('affiliates.landing') }}" class="hover:text-white">Affiliates</a></li>
                    <li><a href="{{ route('account.login') }}" class="hover:text-white">Customer login</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Important</p>
                <p class="mt-4 text-sm leading-relaxed text-white/65">
                    Food supplements are not medicines and are not a substitute for a varied diet.
                </p>
                <ul class="mt-4 space-y-2 text-sm text-white/55">
                    <li><a href="{{ route('seo.sitemap') }}" class="hover:text-white">Sitemap</a></li>
                    <li><a href="{{ url('/llms.txt') }}" class="hover:text-white">llms.txt</a></li>
                    <li><a href="{{ route('seo.feed.google') }}" class="hover:text-white">Google product feed</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <p class="ap-shell py-4 text-xs text-white/45">
                Food supplements, not medicines.
            </p>
        </div>
    </footer>
    @endunless

    @unless (request()->routeIs('checkout.success', 'checkout.show', 'checkout.pay', 'cart.show'))
        @include('partials.email-popup')
    @endunless
</body>
</html>
