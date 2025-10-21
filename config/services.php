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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'facturapi' => [
        'key' => env('FACTURAPI_API_KEY'),
        'secret' => env('FACTURAPI_SECRET_KEY'),
        'sandbox' => env('FACTURAPI_SANDBOX', true),
    ],

    'mercadopago' => [
        'public_key' => env('MERCADOPAGO_PUBLIC_KEY'),
        'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),
        'webhook_secret' => env('MERCADOPAGO_WEBHOOK_SECRET'),
        'sandbox' => env('MERCADOPAGO_SANDBOX', true),
        'cuenta_default_id' => env('MERCADOPAGO_CUENTA_DEFAULT_ID', 1),
    ],

    'twilio' => [
        'sid' => env('TWILIO_SID'),
        'token' => env('TWILIO_TOKEN'),
        'whatsapp_from' => env('TWILIO_WHATSAPP_FROM'),
        'sms_from' => env('TWILIO_SMS_FROM'),
    ],

    'sat' => [
        'rfc_emisor' => env('SAT_RFC_EMISOR'),
        'razon_social' => env('SAT_RAZON_SOCIAL'),
        'regimen_fiscal' => env('SAT_REGIMEN_FISCAL'),
        'codigo_postal' => env('SAT_CODIGO_POSTAL'),
        'certificado_path' => env('SAT_CERTIFICADO_PATH'),
        'key_path' => env('SAT_KEY_PATH'),
        'key_password' => env('SAT_KEY_PASSWORD'),
    ],

];
