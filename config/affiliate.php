<?php

return [
    'commission_rate' => (float) env('AFFILIATE_COMMISSION_RATE', 10),
    'storefront_url' => rtrim(env('AFFILIATE_STOREFRONT_URL', 'https://evorapharma.co.uk'), '/'),
    'customer_discount_percent' => (float) env('AFFILIATE_CUSTOMER_DISCOUNT_PERCENT', 10),
];
