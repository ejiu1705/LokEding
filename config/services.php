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

    'supabase' => [
        'url' => rtrim((string) env('SUPABASE_URL', ''), '/'),
        'secret_key' => env('SUPABASE_SECRET_KEY', env('SUPABASE_SERVICE_ROLE_KEY')),
        'bucket' => env('SUPABASE_STORAGE_BUCKET', 'lokeding-media'),
    ],

    'vercel_blob' => [
        'token' => env('BLOB_READ_WRITE_TOKEN'),
        'store_id' => env('BLOB_STORE_ID'),
        'access' => env('BLOB_ACCESS', 'private'),
        'api_url' => rtrim((string) env('VERCEL_BLOB_API_URL', 'https://vercel.com/api/blob'), '/'),
    ],

];
