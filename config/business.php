<?php

return [
    // Must match the business registered on your payment provider account.
    'legal_name' => env('BUSINESS_LEGAL_NAME', 'Evora Pharma'),
    'trading_as' => env('BUSINESS_TRADING_AS', 'Northline'),
    'structure' => env('BUSINESS_STRUCTURE', 'Sole trader'),

    'address' => [
        'line1' => env('BUSINESS_ADDRESS_LINE1', '148 Bradford Road'),
        'line2' => env('BUSINESS_ADDRESS_LINE2', ''),
        'city' => env('BUSINESS_ADDRESS_CITY', 'Wakefield'),
        'postcode' => env('BUSINESS_ADDRESS_POSTCODE', 'WF1 2AP'),
        'country' => env('BUSINESS_ADDRESS_COUNTRY', 'United Kingdom'),
    ],

    'email' => env('BUSINESS_EMAIL', 'info@evorapharma.co.uk'),
    'phone' => env('BUSINESS_PHONE', '+44 7880 663508'),
    'whatsapp' => env('BUSINESS_WHATSAPP', '447880663508'),
    'hours' => env('BUSINESS_HOURS', 'Monday to Friday, 9am to 5pm (UK time)'),
    'reply_time' => env('BUSINESS_REPLY_TIME', 'within one working day'),

    'currency' => env('BUSINESS_CURRENCY', 'GBP'),
    'currency_symbol' => env('BUSINESS_CURRENCY_SYMBOL', '£'),

    'policies_updated' => env('BUSINESS_POLICIES_UPDATED', '21 October 2026'),
];
