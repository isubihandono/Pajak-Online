<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'ses' => [
        'key' => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => env('SES_REGION', 'us-east-1'),
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model' => App\Model\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
        ],
    ],
    'api_qris_bdki' => env('API_QRIS_BDKI', 'http://10.32.3.52:3443'),
    'tte_bsre' => [
        'url' => env('API_TTE_BSRE'),
        'username' => env('API_TTE_BSRE_USERNAME'),
        'password' => env('API_TTE_BSRE_PASSWORD'),
        'auth' => env('API_TTE_BSRE_AUTH'),
    ],
    'sso_server' => [
        'client_id' => env('SSO_SERVER_CLIENT_ID'),
        'client_secret' => env('SSO_SERVER_CLIENT_SECRET'),
        'url' => env('SSO_SERVER_URL'),
    ],
    'second_mail' => [
        'host' => env('MAILGMAIL_HOST'),
        'port' => env('MAILGMAIL_PORT'),
        'username' => env('MAILGMAIL_USERNAME'),
        'password' => env('MAILGMAIL_PASSWORD'),
        'encryption' => env('MAILGMAIL_ENCRYPTION')
    ],
    'sppt_mail' => [
        'host' => env('MAILSPPT_HOST'),
        'port' => env('MAILSPPT_PORT'),
        'username' => env('MAILSPPT_USERNAME'),
        'password' => env('MAILSPPT_PASSWORD'),
        'encryption' => env('MAILSPPT_ENCRYPTION'),
        'mail_from' => env('MAILSPPT_FROM_ADDRESS'),
        'mail_from_name' => env('MAILSPPT_FROM_NAME')
    ],
    'virtual_account' => [
        'url' => env('VIRTUAL_ACCOUNT_URL', ''),
        'auth' => env('VIRTUAL_ACCOUNT_AUTH', ''),
        'username' => env('VIRTUAL_ACCOUNT_USERNAME', ''),
        'password' => env('VIRTUAL_ACCOUNT_PASSWORD', ''),
    ],
    'api_coretax' => env('API_CORETAX_URL', 'http://10.15.90.117'),

];
