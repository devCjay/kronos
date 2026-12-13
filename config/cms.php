<?php

return [
    // Legacy Blade/settings content remains authoritative until this is explicitly enabled.
    'enabled' => env('CMS_ENABLED', false),
    'cache_ttl' => (int) env('CMS_CACHE_TTL', 3600),
    'default_locale' => env('CMS_DEFAULT_LOCALE', 'en'),
    'allowed_page_types' => ['home', 'standard', 'legal'],
    'allowed_statuses' => ['draft', 'scheduled', 'published', 'archived'],
    'presentation_presets' => ['default', 'compact', 'featured'],
    'components' => [
        'hero' => [
            'fields' => ['eyebrow', 'title', 'highlighted_title', 'phrases', 'description', 'primary_cta', 'secondary_cta', 'disclosure', 'media_id'],
            'settings' => ['preset', 'background_effect'],
        ],
        'rich_text' => [
            'fields' => ['heading', 'body'],
            'settings' => ['preset'],
        ],
        'dynamic_collection' => [
            'fields' => ['heading', 'description', 'source', 'limit'],
            'settings' => ['preset'],
        ],
    ],
];
