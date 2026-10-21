@php
    $seoTitle = trim($__env->yieldContent('title', config('seo.name')));
    $seoDescription = trim($__env->yieldContent('meta_description', config('seo.description')));
    $seoCanonical = trim($__env->yieldContent('canonical', url()->current()));
    $seoRobots = trim($__env->yieldContent('meta_robots', 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'));
    $seoImage = trim($__env->yieldContent('og_image', asset(ltrim(config('seo.default_image'), '/'))));
    $seoType = trim($__env->yieldContent('og_type', 'website'));
    $seoLocale = config('seo.locale', 'en_GB');
@endphp

<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<meta name="robots" content="{{ $seoRobots }}">
<link rel="canonical" href="{{ $seoCanonical }}">
<link rel="alternate" type="application/rss+xml" title="{{ config('seo.name') }} News" href="{{ route('seo.feed.news') }}">

<meta property="og:site_name" content="{{ config('seo.name') }}">
<meta property="og:locale" content="{{ $seoLocale }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
@if (filled(config('seo.twitter')))
    <meta name="twitter:site" content="{{ config('seo.twitter') }}">
@endif

@stack('head')
@stack('jsonld')
