<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Component Prefix
    |--------------------------------------------------------------------------
    |
    | This prefix is used for all UI components.
    | With 'ui' prefix, components are used as <x-ui::button />, <x-ui::switch />
    |
    */
    'prefix' => 'ui',

    /*
    |--------------------------------------------------------------------------
    | Default Component Settings
    |--------------------------------------------------------------------------
    |
    | Default settings for each component type
    |
    */
    'defaults' => [
        'button' => [
            'variant' => 'primary',
            'size' => 'md',
        ],
        'switch' => [
            'size' => 'md',
            'color' => 'blue',
        ],
        'modal' => [
            'size' => 'md',
            'backdrop' => true,
            'keyboard' => true,
        ],
        'card' => [
            'variant' => 'default',
            'padding' => 'md',
            'shadow' => 'md',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom CSS Classes
    |--------------------------------------------------------------------------
    |
    | Override default CSS classes for components
    |
    */
    'css_overrides' => [
        // 'button' => [
        //     'base' => 'your-custom-button-classes',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | JavaScript Configuration
    |--------------------------------------------------------------------------
    |
    | Configure JavaScript behavior
    |
    */
    'javascript' => [
        'auto_init' => true,
        'debug' => env('APP_DEBUG', false),
    ],
];
