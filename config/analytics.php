<?php

return [
    /*
    | Optional Google tag IDs. Leave blank to disable injection.
    */
    'enabled' => env('GOOGLE_TAGS_ENABLED', false),

    'ga4_id' => env('GOOGLE_GA4_ID'),

    'ads_id' => env('GOOGLE_ADS_ID'),

    'gt_id' => env('GOOGLE_GT_ID'),

    'merchant_id' => env('GOOGLE_MC_ID'),

    // Optional Google Tag Manager container (preferred if you migrate to GTM)
    'gtm_id' => env('GOOGLE_GTM_ID'),
];
