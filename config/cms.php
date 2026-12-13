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
    'homepage_sections' => [
        'hero' => ['name' => 'Hero', 'component_type' => 'hero', 'dynamic_source' => 'Blockchain and market presentation', 'content' => ['eyebrow' => 'AI Trading Bots · Always-On Strategy Access', 'title' => 'Automate Your Trading.', 'highlighted_title' => 'Grow Your Portfolio.', 'phrases' => ['Grow Your Portfolio.'], 'description' => 'Deploy automated strategies with transparent controls and round-the-clock access.', 'primary_cta_label' => 'Explore Trading Bots', 'primary_cta_url' => '/trading-bots', 'secondary_cta_label' => 'Create Account', 'secondary_cta_url' => '/register', 'disclosure' => 'Trading involves risk. Results are not guaranteed.'], 'settings' => ['preset' => 'default', 'background_effect' => 'glow']],
        'market_snapshot' => ['name' => 'Market Snapshot', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Cached market service data', 'content' => ['heading' => 'Live Market Snapshot', 'description' => 'Track selected digital-asset markets.', 'source' => 'market_stats', 'limit' => 4], 'settings' => ['preset' => 'default']],
        'exchange_venues' => ['name' => 'Exchange & Venue Strip', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Configured venue list', 'content' => ['heading' => 'Supported Strategy Venues', 'description' => 'Markets available to the strategy catalogue.', 'source' => 'strategy_venues', 'limit' => 9], 'settings' => ['preset' => 'compact']],
        'trading_bots' => ['name' => 'Trading Bot Showcase', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Published TradingBot records', 'content' => ['heading' => 'Explore Automated Strategies', 'description' => 'Compare available strategy profiles before activation.', 'source' => 'trading_bots', 'limit' => 6], 'settings' => ['preset' => 'featured']],
        'projection_calculator' => ['name' => 'Projection Calculator', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Published bot ranges and calculator logic', 'content' => ['heading' => 'Estimate a Strategy Projection', 'description' => 'Explore illustrative outcomes using the selected strategy parameters.', 'source' => 'projection_calculator', 'limit' => 1], 'settings' => ['preset' => 'default']],
        'platform_benefits' => ['name' => 'Platform Benefits', 'component_type' => 'rich_text', 'dynamic_source' => null, 'content' => ['heading' => 'Built for Clear Strategy Operations', 'body' => 'Access, allocate, monitor, and review activity from one professional workspace.'], 'settings' => ['preset' => 'default']],
        'how_it_works' => ['name' => 'How It Works', 'component_type' => 'rich_text', 'dynamic_source' => null, 'content' => ['heading' => 'Start in Three Clear Steps', 'body' => 'Deposit funds, choose a trading bot, and monitor the strategy from your account.'], 'settings' => ['preset' => 'default']],
        'account_activity' => ['name' => 'Account Activity', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Completed deposit and withdrawal records', 'content' => ['heading' => 'Records You Can Review', 'description' => 'Privacy-safe account activity and transaction status presentation.', 'source' => 'account_activity', 'limit' => 12], 'settings' => ['preset' => 'compact']],
        'blockchain_networks' => ['name' => 'Blockchain Networks', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Blockchain and token records', 'content' => ['heading' => 'Direct Crypto Deposits & Withdrawals', 'description' => 'Supported settlement networks configured by the platform operator.', 'source' => 'blockchains', 'limit' => 12], 'settings' => ['preset' => 'default']],
        'compliance' => ['name' => 'Compliance', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Existing certificate and regulatory settings', 'content' => ['heading' => 'Compliance Information', 'description' => 'Review the public documents and disclosures supplied by the platform operator.', 'source' => 'compliance', 'limit' => 6], 'settings' => ['preset' => 'default']],
        'team' => ['name' => 'Team', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'ManagementTeam records', 'content' => ['heading' => 'Meet the Team', 'description' => 'The people supporting the platform.', 'source' => 'management_team', 'limit' => 8], 'settings' => ['preset' => 'default']],
        'reviews' => ['name' => 'Client Reviews', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'ClientReview records', 'content' => ['heading' => 'What Clients Say', 'description' => 'Published feedback from platform users.', 'source' => 'client_reviews', 'limit' => 8], 'settings' => ['preset' => 'default']],
        'faq' => ['name' => 'Frequently Asked Questions', 'component_type' => 'dynamic_collection', 'dynamic_source' => 'Ordered active Faq records', 'content' => ['heading' => 'Frequently Asked Questions', 'description' => 'Answers to common platform and account questions.', 'source' => 'faqs', 'limit' => 10], 'settings' => ['preset' => 'default']],
        'final_cta' => ['name' => 'Final Call to Action', 'component_type' => 'rich_text', 'dynamic_source' => 'Authentication-aware destination logic', 'content' => ['heading' => 'Ready to Explore Automated Trading?', 'body' => 'Create an account or sign in to review available strategies.', 'primary_cta_label' => 'Get Started', 'primary_cta_url' => '/register', 'secondary_cta_label' => 'Sign In', 'secondary_cta_url' => '/login'], 'settings' => ['preset' => 'featured']],
    ],
];
