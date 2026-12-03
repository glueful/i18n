<?php

declare(strict_types=1);

return [
    'default_locale' => 'en',
    'fallback_locale' => 'en',
    'enabled_locales' => ['en'],
    'request_override' => true,
    'missing_tracking' => false,
    'missing_rate_limit_seconds' => 60,
    'missing_max_rows' => 10000,
    'db_overrides_catalogs' => true,
    // HTTP routes. A framework route switch (folded into the cached route table's signature),
    // so flipping I18N_ROUTES_ENABLED rebuilds the table. Off removes every route this
    // extension registers while keeping its services, for hosts that mount their own API.
    'routes_enabled' => env('I18N_ROUTES_ENABLED', true),
];
