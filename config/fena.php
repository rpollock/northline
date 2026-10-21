<?php

return [
    'integration_id' => env('FENA_INTEGRATION_ID'),
    'integration_secret' => env('FENA_INTEGRATION_SECRET'),
    'bank_account_id' => env('FENA_BANK_ACCOUNT_ID'),
    'status_url' => env('FENA_STATUS_URL', 'https://epos.api.prod-gcp.fena.co/public/payment-flow/payment/'),
];
