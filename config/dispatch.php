<?php

declare(strict_types=1);

use App\Dispatching\Strategies\BestFitStrategy;
use App\Dispatching\Strategies\LeastLoadedStrategy;

return [
    // Shared secret for the X-Api-Key header.
    'api_key' => env('DISPATCH_API_KEY', ''),

    // Vehicle selection strategy used by automatic assignment: best_fit | least_loaded.
    'strategy' => env('DISPATCH_STRATEGY', 'best_fit'),

    'strategies' => [
        'best_fit'     => BestFitStrategy::class,
        'least_loaded' => LeastLoadedStrategy::class,
    ],

    // Notification microservice; when the URL is empty events are only logged.
    'notifications' => [
        'url'     => env('NOTIFICATION_SERVICE_URL', ''),
        'api_key' => env('NOTIFICATION_SERVICE_API_KEY', ''),
    ],
];
