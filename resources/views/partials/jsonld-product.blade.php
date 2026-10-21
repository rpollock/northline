@php
    /** @var \App\Models\Product $product */
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => $product->seo_description ?: $product->summary ?: strip_tags((string) $product->description),
        'sku' => $product->slug,
        'image' => array_values(array_filter([$product->imageSrc()])),
        'brand' => [
            '@type' => 'Brand',
            'name' => config('seo.merchant.brand'),
        ],
        'category' => $product->category?->name,
        'url' => route('products.show', $product),
        'offers' => [
            '@type' => 'Offer',
            'url' => route('products.show', $product),
            'priceCurrency' => strtoupper((string) config('stripe.currency', 'gbp')),
            'price' => number_format((float) $product->price, 2, '.', ''),
            'availability' => 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'shippingDetails' => [
                '@type' => 'OfferShippingDetails',
                'shippingRate' => [
                    '@type' => 'MonetaryAmount',
                    'value' => config('seo.merchant.shipping_price'),
                    'currency' => strtoupper((string) config('stripe.currency', 'gbp')),
                ],
                'shippingDestination' => [
                    '@type' => 'DefinedRegion',
                    'addressCountry' => 'GB',
                ],
                'deliveryTime' => [
                    '@type' => 'ShippingDeliveryTime',
                    'handlingTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => 0,
                        'maxValue' => 1,
                        'unitCode' => 'DAY',
                    ],
                    'transitTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => 1,
                        'maxValue' => 1,
                        'unitCode' => 'DAY',
                    ],
                ],
            ],
        ],
    ];

    $crumbs = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => route('products.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $product->category?->name ?: 'Catalogue', 'item' => $product->category ? route('categories.show', $product->category) : route('products.index')],
            ['@type' => 'ListItem', 'position' => 4, 'name' => $product->name, 'item' => route('products.show', $product)],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($data, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($crumbs, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
