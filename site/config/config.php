<?php

use Kirby\Cms\App;
use Kirby\Cms\Page;

return [

    'debug' => env('KIRBY_DEBUG', false),

    'date' => [
        'handler' => 'intl'
    ],

    'languages' => env('KIRBY_MULTILANG', false),

    'panel' => [
        'install' => env('KIRBY_PANEL_INSTALL', false),
        'slug' => env('KIRBY_PANEL_SLUG', 'panel')
    ],

    'thumbs' => [
        'format' => 'webp',
        'quality' => 80,
        'presets' => [
            'default' => ['format' => 'webp', 'quality' => 80],
            'cover' => ['width' => 1200],
            'gallery' => ['width' => 800],
            'album-cover' => ['width' => 1024, 'height' => 1024],
            'album-card' => ['width' => 400, 'height' => 500, 'crop' => true],
            'note-cover' => ['width' => 1200, 'height' => 600, 'crop' => true],
            'note-card' => ['width' => 320, 'height' => 180, 'crop' => true]
        ],
        'srcsets' => [
            'default' => [360, 720, 1024, 1280, 1536]
        ]
    ],

    'cache' => [
        'pages' => [
            'active' => env('KIRBY_CACHE', false),
            'ignore' => fn(Page $page) => $page->kirby()->user() !== null
        ]
    ],

    // See: https://kirby.tools/docs/headless/usage/field-methods#toresolvedblocks
    'blocksResolver' => require __DIR__ . '/blocks-resolver.php',

    // See: https://kirby.tools/docs/headless/usage/field-methods#resolvepermalinks
    'permalinksResolver' => [
        // Strips the origin from URLs.
        'urlParser' => function (string $url, App $kirby) {
            $path = parse_url($url, PHP_URL_PATH);
            return $path;
        }
    ],

    'kql' => [
        'auth' => 'bearer'
    ],

    'cors' => [
        'allowOrigin' => env('KIRBY_CORS_ALLOW_ORIGIN', '*'),
        'allowHeaders' => true,
        'maxAge' => 86400
    ],

    // See: https://kirby.tools/docs/headless/configuration/authentication
    'headless' => [
        'globalRoutes' => true,

        'token' => env('KIRBY_HEADLESS_API_TOKEN', ''),

        'sitemap' => [
            'exclude' => [
                'templates' => ['error', 'sandbox']
            ]
        ],

        'panel' => [
            // Preview URL for the Panel preview button.
            'frontendUrl' => env('KIRBY_HEADLESS_FRONTEND_URL'),
            'redirect' => true
        ]
    ]

];
