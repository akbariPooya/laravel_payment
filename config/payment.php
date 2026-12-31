<?php

/*
|--------------------------------------------------------------------------
| Payment Package Configuration
|--------------------------------------------------------------------------
|
| All gateways are configured through environment variables so the package
| can be shared across multiple projects without touching the source code.
| Sensible defaults keep the existing production setup working.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Default Gateway
    |--------------------------------------------------------------------------
    |
    | The gateway resolved when no explicit name is passed to the manager.
    |
    */

    'default' => env('PAYMENT_DEFAULT_GATEWAY', 'zibal'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Client
    |--------------------------------------------------------------------------
    |
    | Global retry/timeout settings applied to every gateway call.
    |
    */

    'http' => [
        'retry'          => (int)env('PAYMENT_HTTP_RETRY', 3),
        'retry_sleep_ms' => (int)env('PAYMENT_HTTP_RETRY_SLEEP_MS', 200),
        'timeout'        => (int)env('PAYMENT_HTTP_TIMEOUT', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | The package registers a `daily` log channel (storage/logs/payment.log)
    | unless the host application already defines it. Files are rotated
    | automatically as payment-YYYY-MM-DD.log.
    |
    */

    'logging' => [
        'enabled'     => (bool)env('PAYMENT_LOG_ENABLED', true),
        'channel'     => env('PAYMENT_LOG_CHANNEL', 'payment'),
        'days'        => (int)env('PAYMENT_LOG_DAYS', 30),
        'level'       => env('PAYMENT_LOG_LEVEL', 'debug'),
        'log_payload' => (bool)env('PAYMENT_LOG_PAYLOAD', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Gateways
    |--------------------------------------------------------------------------
    */

    'gateways' => [

        'zibal' => [
            'sandbox'       => env('ZIBAL_SANDBOX'),
            'merchant_id'   => env('ZIBAL_MERCHANT_ID'),
            'callback_url'  => env('ZIBAL_CALLBACK_URL'),
            'base_url'      => env('ZIBAL_BASE_URL', 'https://gateway.zibal.ir/v1'),
            'payment_url'   => env('ZIBAL_PAYMENT_URL', 'https://gateway.zibal.ir/start'),
            // Optional comma separated list of card numbers allowed to pay.
            'allowed_cards' => env('ZIBAL_ALLOWED_CARDS'),
            'zibal_lazy'    => env('ZIBAL_LAZY', true),
        ],

        'zarinpal' => [
            'sandbox'           => env('ZARINPAL_SANDBOX'),
            'merchant_id'       => env('ZARINPAL_MERCHANT_ID'),
            'callback_url'      => env('ZARINPAL_CALLBACK_URL'),
            'base_url'          => env('ZARINPAL_BASE_URL', 'https://api.zarinpal.com/pg/v4'),
            'payment_url'       => env('ZARINPAL_PAYMENT_URL', 'https://www.zarinpal.com/pg/StartPay'),
            'sandbox_url'       => 'https://sandbox.zarinpal.com/pg/v4',
            'currency'          => env('ZARINPAL_CURRENCY', 'IRR'),
            // Zarinpal expects Rial while the application stores Toman.
            'amount_multiplier' => (int)env('ZARINPAL_AMOUNT_MULTIPLIER', 10),
        ],

        'paymento' => [
            'api_key'       => env('PAYMENTO_API_KEY'),
            'secret_key'    => env('PAYMENTO_SECRET_KEY'),
            'callback_url'  => env('PAYMENTO_CALLBACK_URL'),
            'base_url'      => env('PAYMENTO_BASE_URL', 'https://api.paymento.io/v1'),
            'payment_url'   => env('PAYMENTO_PAYMENT_URL', 'https://app.paymento.io/gateway'),
            'fiat_currency' => env('PAYMENTO_FIAT_CURRENCY', 'USD'),
            // 1 = low risk (fastest settlement), see Paymento docs.
            'risk_speed'    => env('PAYMENTO_RISK_SPEED', '1'),
        ],

        'aqayepardakht' => [
            'sandbox'          => env('AQAYEPARDAKHT_SANDBOX'),
            'pin'              => env('AQAYEPARDAKHT_PIN'),
            'callback_url'     => env('AQAYEPARDAKHT_CALLBACK_URL'),
            'callback_method'  => env('AQAYEPARDAKHT_CALLBACK_METHOD', 'GET'),
            'base_url'         => env('AQAYEPARDAKHT_BASE_URL', 'https://panel.aqayepardakht.ir/api/v2'),
            'payment_url'      => env('AQAYEPARDAKHT_PAYMENT_URL', 'https://panel.aqayepardakht.ir/startpay'),
            // Optional 16-digit card number allowed to pay.
            'card_number'      => env('AQAYEPARDAKHT_CARD_NUMBER'),
        ],

    ],

];
