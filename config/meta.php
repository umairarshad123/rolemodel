<?php

$list = static fn (?string $value): array => array_values(array_filter(array_map('trim', explode(',', (string) $value))));

return [
    // Master switch. Nothing is collected from visitors while this is false.
    'enabled' => (bool) env('META_TRACKING_ENABLED', false),

    // Second switch: set true only after the dataset category, event restrictions
    // and privacy settings have been checked in Events Manager. Nothing is sent
    // to Meta (browser or server) until both are true.
    'privacy_verified' => (bool) env('META_PRIVACY_VERIFIED', false),

    'pixel_id' => env('META_PIXEL_ID', '1856751802336849'),
    'access_token' => env('META_CAPI_ACCESS_TOKEN'),
    'graph_version' => env('META_GRAPH_VERSION', 'v25.0'),
    'test_event_code' => env('META_TEST_EVENT_CODE'),

    // opt_in: nothing until the visitor accepts. opt_out: tracks unless declined.
    // Global Privacy Control is treated as a decline in both modes.
    'consent_mode' => env('META_CONSENT_MODE', 'opt_in') === 'opt_out' ? 'opt_out' : 'opt_in',

    // Send SHA-256 hashed email, phone and name with conversions.
    'send_contact_match' => (bool) env('META_SEND_CONTACT_MATCH', false),

    // Send webhook conversions for buyers with no stored consent record (opt_in mode only).
    'send_unmatched' => (bool) env('META_SEND_UNMATCHED_CONVERSIONS', false),

    // Events allowed to reach Meta. Remove any that Events Manager restricts.
    // Removed events are still recorded internally.
    'allowed_events' => $list(env('META_ALLOWED_EVENTS', 'PageView,ViewContent,PricingViewed,ReviewButtonClick,CTAClick,FormStarted,BookingStarted,Contact,ScrollDepth,VideoProgress,InitiateCheckout,Lead,Schedule,Purchase,Subscribe')),

    'queue_connection' => env('META_QUEUE_CONNECTION', 'database'),
    'queue' => 'meta',
    'retention_days' => (int) env('TRACKING_RETENTION_DAYS', 90),

    'commas' => [
        'api_key' => env('COMMAS_API_KEY'),
        'webhook_secret' => env('COMMAS_WEBHOOK_SECRET'),
        'base_url' => env('COMMAS_API_BASE', 'https://www.fanbasis.com'),
        // "commas product id:neutral code". Ids are the last part of each checkout link.
        'products' => $list(env('COMMAS_PRODUCT_MAP', 'k50QX:gold,nZ9Ql:platinum')),
        'send_renewals' => (bool) env('META_SEND_RENEWALS', false),
    ],

    'ghl' => [
        'webhook_secret' => env('GHL_BOOKING_WEBHOOK_SECRET'),
        'calendar_ids' => $list(env('GHL_BOOKING_CALENDAR_IDS', 'wkArzIZSWT7z9ivLTCCT,TIKn5vGDNkeYZIhkMfmF')),
    ],

    'skool' => [
        'webhook_secret' => env('SKOOL_WEBHOOK_SECRET'),
        // Leave false if Skool's own Meta pixel plugin is on, or joins count twice.
        'send_to_meta' => (bool) env('META_SKOOL_SERVER_EVENTS', false),
    ],
];
