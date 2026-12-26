<?php

declare(strict_types=1);

return [
    'brand' => [
        'name' => env('APP_NAME', 'LUXE'),
        'tagline' => 'Architectural Essentials & Quiet Luxury',
        'support_email' => env('MAIL_FROM_ADDRESS', 'concierge@luxe-atelier.test'),
        'atelier_location' => 'Milan · Mumbai · Paris',
    ],

    'currency' => [
        'default' => env('LUXE_DEFAULT_CURRENCY', 'INR'),
        'supported' => ['INR', 'USD'],
        'fallback_usd_rate' => (float) env('LUXE_USD_EXCHANGE_RATE', 0.012000),
    ],

    'tax' => [
        'rate_percent' => 0.0, // Luxury inclusive pricing display (taxes included in MRP)
    ],

    'media' => [
        'max_upload_kb' => 4096,
        'product_max_width' => 1400,
        'banner_max_width' => 1920,
        'webp_quality' => 86,
    ],
];
