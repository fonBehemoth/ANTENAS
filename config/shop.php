<?php

/*
 * Регіони продажу. Ціна визначається країною доставки, а не IP покупця.
 * Зараз увімкнено лише Україну; щоб відкрити ринок — додати код у enabled_regions
 * і заповнити ціни в цій валюті в адмінці.
 */
return [
    'base_currency' => 'UAH',

    'enabled_regions' => array_filter(explode(',', env('SHOP_REGIONS', 'UA'))),

    'regions' => [
        'UA' => ['currency' => 'UAH', 'countries' => ['UA']],
        'EU' => ['currency' => 'EUR', 'countries' => [
            'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE', 'IT',
            'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE',
        ]],
        'US' => ['currency' => 'USD', 'countries' => ['US']],
        'IL' => ['currency' => 'USD', 'countries' => ['IL']],
    ],

    // Платіжні провайдери: ключ => клас, що реалізує App\Payments\PaymentGateway.
    'payments' => [
        'default' => env('PAYMENT_PROVIDER', 'manual'),
        'providers' => [
            'manual' => App\Payments\ManualGateway::class,
            // 'monobank' => App\Payments\MonobankGateway::class,  // plata by mono — після отримання токена
            // 'stripe'   => App\Payments\StripeGateway::class,    // для EUR/USD
        ],
        // Який провайдер для якої валюти (якщо не вказано — default).
        'by_currency' => [],
    ],
];
