@php
    $org = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('seo.name'),
        'legalName' => config('seo.organization.legal_name'),
        'url' => url('/'),
        'logo' => asset(ltrim(config('seo.default_image'), '/')),
        'description' => config('seo.description'),
        'email' => config('seo.organization.email'),
        'telephone' => config('seo.organization.phone'),
        'areaServed' => 'GB',
    ];
    if (! empty(config('seo.organization.same_as'))) {
        $org['sameAs'] = config('seo.organization.same_as');
    }

    $website = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => config('seo.name'),
        'url' => url('/'),
        'description' => config('seo.description'),
        'inLanguage' => 'en-GB',
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('products.index').'?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($org, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($website, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
