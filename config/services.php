<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'signature_secret_key' => env('MIDTRANS_SIGNATURE_SECRET_KEY'),
        'sandbox_merchant_id' => env('MIDTRANS_SANDBOX_MERCHANT_ID'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
        'sandbox_ca_bundle' => env('MIDTRANS_SANDBOX_CA_BUNDLE'),
        'snap_page_expiry_minutes' => 15,
        // Kandidat untuk diuji. Aktivasi juga memerlukan bukti Sandbox dan dukungan aplikasi.
        'sandbox_channels' => array_values(array_filter(array_map('trim', explode(',', (string) env('MIDTRANS_SANDBOX_CHANNELS', 'bca_va,bni_va,bri_va,echannel,dana,other_qris'))))),
        'sandbox_verified_channels' => array_values(array_filter(array_map('trim', explode(',', (string) env('MIDTRANS_SANDBOX_VERIFIED_CHANNELS', ''))))),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'rajaongkir' => [
        'key' => env('RAJAONGKIR_API_KEY'),
        'base_url' => env(
            'RAJAONGKIR_BASE_URL',
            'https://rajaongkir.komerce.id/api/v1'
        ),
        'origin_id' => env('RAJAONGKIR_ORIGIN_ID'),
        'couriers' => env(
            'RAJAONGKIR_COURIERS',
            'jne:jnt'
        ),
        'timeout' => 20,
        'simulasi_pengiriman' => env('RAJAONGKIR_SIMULASI_PENGIRIMAN', false),
    ],
];
