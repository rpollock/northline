<?php

return [
    'api_key' => env('MOLLIE_API_KEY'),
    'currency' => env('MOLLIE_CURRENCY', 'GBP'),
    'base_url' => env('MOLLIE_BASE_URL', 'https://api.mollie.com/v2'),
];
