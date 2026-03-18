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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'quran' => [
        'base_url' => env('QURAN_API_BASE_URL', 'https://api.alquran.cloud/v1'),
        'live_stream_url' => env('QURAN_LIVE_STREAM_URL', 'https://download.quranicaudio.com/quran/abdul_basit_murattal/001.mp3'),
    ],

    'prayer' => [
        'base_url' => env('PRAYER_API_BASE_URL', 'https://api.aladhan.com/v1'),
        'method' => env('PRAYER_CALC_METHOD', 2),
    ],

];
