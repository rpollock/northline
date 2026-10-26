<?php

return [
    /*
    | Optional Google tag IDs. Leave blank to disable injection.
    */
    'enabled' => env('GOOGLE_TAGS_ENABLED', true),

    'ga4_id' => env('GOOGLE_GA4_ID', 'G-VWEXTYMVFG'),

    'ads_id' => env('GOOGLE_ADS_ID', 'AW-18508633816'),

    'gt_id' => env('GOOGLE_GT_ID', 'GT-5R7PH6ZD'),

    'merchant_id' => env('GOOGLE_MC_ID', 'MC-GJC1DJF4ZG'),

    // Optional Google Tag Manager container (preferred if you migrate to GTM)
    'gtm_id' => env('GOOGLE_GTM_ID'),

    // Full send_to value from Google Ads, for example AW-18508633816/AbCdEfGhIj
    'ads_conversion_send_to' => env('GOOGLE_ADS_CONVERSION_SEND_TO'),

    'linker_domains' => array_values(array_filter(array_map(
        trim(...),
        explode(',', (string) env(
            'GOOGLE_LINKER_DOMAINS',
            'evorapharma.co.uk,www.evorapharma.co.uk,checkout.evorapharma.co.uk'
        ))
    ))),
];
