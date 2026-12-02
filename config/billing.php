<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Billing & Paywalls Enabled
    |--------------------------------------------------------------------------
    |
    | When false, all AI features and competitions are completely free and
    | unrestricted: credits are never deducted, low-balance Paystack emails
    | are never sent, paid competitions appear and join as free, and web
    | top-up / competition payment routes return 404.
    |
    */
    'enabled' => filter_var(env('BILLING_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
];
