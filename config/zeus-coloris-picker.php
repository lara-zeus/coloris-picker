<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Coloris Asset URLs
    |--------------------------------------------------------------------------
    |
    | URLs loaded lazily via Filament's x-load-css and x-load-js directives.
    | Override these if you prefer self-hosted assets.
    |
    */
    'assets' => [
        'css' => 'https://cdn.jsdelivr.net/npm/@melloware/coloris@0.25.0/dist/coloris.min.css',
        'js' => 'https://cdn.jsdelivr.net/npm/@melloware/coloris@0.25.0/dist/umd/coloris.min.js',
    ],

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    |
    | Package-wide defaults for ColorisPicker fields. Any option can still
    | be overridden per field instance using its fluent method.
    |
    */
    'defaults' => [
        'theme' => 'pill',
        'theme_mode' => 'auto',
        'margin' => 2,
        'format' => 'hex',
        'format_toggle' => false,
        'alpha' => false,
        'swatches' => [
            '#ffffff', '#d4d4d4', '#a3a3a3', '#737373', '#404040', '#171717', '#000000',
            '#ef4444', '#f97316', '#eab308', '#22c55e', '#06b6d4', '#3b82f6', '#a855f7',
        ],
        'swatches_only' => false,
        'close_button' => false,
        'focus_input' => true,
        'select_input' => false,
        'wrap' => true,
        'inline' => false,
        'default_color' => '#000000',
        'recent_colors' => true,
        'max_recent_colors' => 7,
        'recent_colors_storage_key' => 'zeus_coloris_recent_colors',
    ],
];
