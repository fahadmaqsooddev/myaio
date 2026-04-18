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

    'nmi' => [
        'security_key' => env('NMI_SECURITY_KEY'),
        'endpoint'     => env('NMI_ENDPOINT'),
        ],
        
    'moz' => [
        'basic_token' => env('MOZ_V2_BASIC_TOKEN'),
    ],

    'serpapi' => [
        'key' => env('SERPAPI_KEY', ''),
    ],
    // config/services.php
    'dataforseo' => [
        'base_url' => env('DATAFORSEO_BASE_URL', 'https://api.dataforseo.com'),
        'base'     => env('DATAFORSEO_BASE', 'https://api.dataforseo.com'),
        'login'    => env('DATAFORSEO_LOGIN'),
        'password' => env('DATAFORSEO_PASSWORD'),
        'timeout'  => env('DATAFORSEO_TIMEOUT', 30),
        'connect_timeout'  => env('DATAFORSEO_CONNECT_TIMEOUT', 15),
        'read_timeout'     => env('DATAFORSEO_READ_TIMEOUT', 120),
    ],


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

    'pagespeed' => [
        'api_key' => env('PAGESPEED_API_KEY'),
    ],

    'seoreview' => [
        'api_key' => env('SEOREVIEWTOOL_API_KEY'),
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
    ],

    'claude' => [
        'api_key' => env('CLOUD_SONNET_KEY'),
    ],


    'domainr' => [
        'api_key' => env('DOMAINR_API_KEY'),
        'api_host' => env('DOMAINR_API_HOST', 'domainr.p.rapidapi.com'),
    ],

    'seo_review_tools' => [
    'api_key' => env('SEO_REVIEW_TOOLS_API_KEY'),
    ],

    'myaio' => [
    'crawler_key' => env('MYAIO_CRAWLER_KEY', 'your_secret_api_key'),
    ],
    'google' => [
    'client_id' => env('GOOGLE_BUSINESS_CLIENT_ID'),
    'client_secret' => env('GOOGLE_BUSINESS_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_BUSINESS_REDIRECT_URI'),
    'geocoding_key' => env('GOOGLE_GEOCODING_KEY'),
    'places_key'    => env('GOOGLE_PLACES_KEY'),
],
    'gsc' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
    ],

    'serpstat' => [
    'token'    => env('SERPSTAT_API_TOKEN'),
    'se'       => env('SERPSTAT_SE', 'us'),               // default search DB
    'base_url' => env('SERPSTAT_BASE_URL', 'https://api.serpstat.com/v4/'),
],

    'myaio_api_key' => [
        'api_key' => env('MYAIO_API_KEY'),
    ],

    'brightlocal' => [
    'api_key' => env('BRIGHTLOCAL_API_KEY'),
    'base_url' => env('BRIGHTLOCAL_BASE_URL', 'https://api.brightlocal.com'),
],

    'sheets' => [
        'spreadsheet_1_id' => env('GOOGLE_SPREADSHEET_1_ID'),
        'spreadsheet_2_id' => env('GOOGLE_SPREADSHEET_2_ID'),
        'credentials_path' => config_path('service-account.json'),
        
        'tabs' => [
            'sheet_1' => env('SHEET_1_TAB_NAME', 'Orders'),
            'sheet_2' => env('SHEET_2_TAB_NAME', 'Aggregators'),
        ],
            'cache_ttl' => 3300,
    ],
];
