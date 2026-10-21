<?php

return [
    'name' => env('SEO_SITE_NAME', 'Northline'),
    'tagline' => env('SEO_TAGLINE', 'Everyday vitamins and minerals, UK'),
    'description' => env(
        'SEO_DESCRIPTION',
        'Northline sells everyday vitamins and minerals with clear labels and tracked UK delivery. Food supplements, not medicines.'
    ),
    'locale' => env('SEO_LOCALE', 'en_GB'),
    'twitter' => env('SEO_TWITTER', ''),
    'default_image' => env('SEO_DEFAULT_IMAGE', '/images/og.svg'),
    'organization' => [
        'legal_name' => env('SEO_LEGAL_NAME', 'Northline'),
        'email' => env('SEO_EMAIL', 'hello@northline.test'),
        'phone' => env('SEO_PHONE', ''),
        'same_as' => array_values(array_filter([
            env('SEO_SAME_AS_1'),
            env('SEO_SAME_AS_2'),
            env('SEO_SAME_AS_3'),
        ])),
    ],
    'merchant' => [
        'brand' => env('SEO_BRAND', 'Northline'),
        'condition' => 'new',
        'availability' => 'in_stock',
        'google_product_category' => env('SEO_GPC', 'Health & Beauty > Health Care > Fitness & Nutrition > Vitamins & Supplements'),
        'shipping_country' => 'GB',
        'shipping_price' => env('SEO_SHIPPING_PRICE', '8.99'),
        'shipping_service' => 'Royal Mail Special Delivery Guaranteed by 1pm',
    ],
];
