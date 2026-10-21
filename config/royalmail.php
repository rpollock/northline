<?php

return [
    /*
    | demo  — generate printable shipping slips locally (no API calls)
    | live  — call Royal Mail Shipping API with credentials below
    */
    'mode' => env('ROYAL_MAIL_MODE', 'demo'),

    'base_url' => env('ROYAL_MAIL_BASE_URL', 'https://api.royalmail.net'),
    'client_id' => env('ROYAL_MAIL_CLIENT_ID'),
    'client_secret' => env('ROYAL_MAIL_CLIENT_SECRET'),
    'account_number' => env('ROYAL_MAIL_ACCOUNT_NUMBER'),

    // Free Special Delivery when order subtotal (after discount) reaches this amount.
    'free_shipping_threshold' => (float) env('ROYAL_MAIL_FREE_THRESHOLD', 200),

    'shipper' => [
        'company' => env('ROYAL_MAIL_SHIPPER_COMPANY', 'Northline'),
        'name' => env('ROYAL_MAIL_SHIPPER_NAME', 'Fulfilment Desk'),
        'line1' => env('ROYAL_MAIL_SHIPPER_LINE1', '1 Example Street'),
        'line2' => env('ROYAL_MAIL_SHIPPER_LINE2', ''),
        'city' => env('ROYAL_MAIL_SHIPPER_CITY', 'London'),
        'county' => env('ROYAL_MAIL_SHIPPER_COUNTY', ''),
        'postcode' => env('ROYAL_MAIL_SHIPPER_POSTCODE', 'EC1A 1BB'),
        'country' => env('ROYAL_MAIL_SHIPPER_COUNTRY', 'GB'),
        'email' => env('ROYAL_MAIL_SHIPPER_EMAIL', 'orders@northline.test'),
        'phone' => env('ROYAL_MAIL_SHIPPER_PHONE', ''),
    ],

    'services' => [
        'special_delivery' => [
            'label' => 'Royal Mail Special Delivery Guaranteed by 1pm',
            'code' => env('ROYAL_MAIL_SERVICE_CODE_SD', 'SD1'),
            'price' => (float) env('ROYAL_MAIL_SD_PRICE', 8.99),
            'eta' => 'Next working day · tracked & signed for · order before 4pm for same-day dispatch',
        ],
    ],
];
