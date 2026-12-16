<?php

return [
    // Keep dark mode authoritative until each light-mode phase is approved.
    'light_mode_enabled' => filter_var(env('LIGHT_MODE_ENABLED', false), FILTER_VALIDATE_BOOL),
    'default_theme' => env('UI_DEFAULT_THEME', 'dark'),
];
