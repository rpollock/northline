@php
    $storefront = rtrim((string) config('services.catalogue.url'), '/');
@endphp
<div class="bg-ap-navy text-ap-white">
    <p class="ap-shell py-2 text-center text-[0.7rem] font-semibold tracking-[0.12em] uppercase">
        Secure ordering · Royal Mail Special Delivery by 1pm · Order before 4pm
    </p>
</div>

<header class="ap-header" data-ap-header>
    <input type="checkbox" id="ap-nav-toggle" class="ap-header__toggle" data-ap-nav-toggle>
    <label for="ap-nav-toggle" class="ap-header__scrim" aria-hidden="true"></label>
    <div class="ap-shell ap-header__bar">
        <a href="{{ $storefront }}" class="ap-header__logo">
            <span class="ap-header__mark" aria-hidden="true"></span>
            Evora
        </a>

        <nav id="site-nav" class="ap-header__nav" data-ap-nav aria-label="Primary">
            <a href="{{ $storefront }}">Home</a>
            <a href="{{ $storefront }}/products">Products</a>
            <a href="{{ $storefront }}/news">News</a>
            <a href="{{ $storefront }}/affiliates">Affiliates</a>
            <a href="{{ $storefront }}/contact">Contact</a>
            <a href="{{ $storefront }}/account/login" class="ap-header__nav-account">Log in</a>
        </nav>

        <div class="ap-header__actions">
            <a href="{{ $storefront }}/account/login" class="ap-header__account">Log in</a>
            <a href="{{ $storefront }}/cart" class="ap-header__basket">Basket</a>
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
