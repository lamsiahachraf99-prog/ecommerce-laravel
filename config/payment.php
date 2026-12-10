<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment driver
    |--------------------------------------------------------------------------
    |
    | simulated : no account needed, fake card + fake PayPal page (default)
    | stripe    : Stripe Checkout in test mode (card payments)
    | paypal    : PayPal sandbox (PayPal payments)
    |
    | Cash on delivery works with every driver.
    |
    */

    'driver' => env('PAYMENT_DRIVER', 'simulated'),

    'stripe' => [
        'secret' => env('STRIPE_SECRET'),
        // Currency sent to Stripe and the multiplier from MAD to that currency.
        'currency' => env('STRIPE_CURRENCY', 'mad'),
        'rate' => (float) env('STRIPE_RATE', 1),
    ],

    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'secret' => env('PAYPAL_SECRET'),
        'mode' => env('PAYPAL_MODE', 'sandbox'), // sandbox or live
        // PayPal does not accept MAD, so the amount is converted before it is sent.
        'currency' => env('PAYPAL_CURRENCY', 'USD'),
        'rate' => (float) env('PAYPAL_RATE', 0.10),
    ],

];
