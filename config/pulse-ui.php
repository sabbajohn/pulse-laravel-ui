<?php

return [
    'enabled' => env('PULSE_UI_ENABLED', true),

    'route_prefix' => env('PULSE_UI_ROUTE_PREFIX', 'pulse-ui'),

    'middleware' => array_values(array_filter(explode(',', env('PULSE_UI_MIDDLEWARE', 'web,auth')))),

    'inertia_page' => env('PULSE_UI_INERTIA_PAGE', 'PulseUi/Index'),

    'branding' => [
        'app_name' => env('PULSE_UI_APP_NAME', 'Pulse Integration Console'),
        'logo_path' => env('PULSE_UI_LOGO_PATH', '/vendor/pulse-laravel-ui/pulse-mark.svg'),
        'support_email' => env('PULSE_UI_SUPPORT_EMAIL', 'integrations@vora.com'),
        'docs_url' => env('PULSE_UI_DOCS_URL', 'https://github.com/vora-sys/Pulse/blob/main/VoraPulse/docs/integracao/quickstart-sdk.md'),
        'openapi_url' => env('PULSE_UI_OPENAPI_URL', 'https://github.com/vora-sys/Pulse/blob/main/VoraPulse/docs/openapi/pulse-public-v2.openapi.json'),
    ],

    'publish' => [
        'pages_path' => resource_path('js/pages/PulseUi'),
        'components_path' => resource_path('js/components/pulse-ui'),
        'assets_path' => public_path('vendor/pulse-laravel-ui'),
    ],
];
