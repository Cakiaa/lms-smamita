<?php
return [
    'postmark' => ['token' => env('POSTMARK_TOKEN')],
    'ses' => ['key' => env('AWS_ACCESS_KEY_ID'), 'secret' => env('AWS_SECRET_ACCESS_KEY'), 'region' => env('AWS_DEFAULT_REGION', 'us-east-1')],
    'midtrans' => ['server_key' => env('MIDTRANS_SERVER_KEY'), 'client_key' => env('MIDTRANS_CLIENT_KEY'), 'is_production' => env('MIDTRANS_IS_PRODUCTION', false)],
    'xendit' => ['secret_key' => env('XENDIT_SECRET_KEY')],
    'whatsapp' => ['url' => env('WHATSAPP_API_URL'), 'token' => env('WHATSAPP_API_TOKEN')],
];
