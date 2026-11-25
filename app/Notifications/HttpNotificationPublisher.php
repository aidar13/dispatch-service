<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Contracts\NotificationPublisher;
use Illuminate\Http\Client\Factory as Http;

/** Sends events to the (separate) notification microservice over HTTP. */
final class HttpNotificationPublisher implements NotificationPublisher
{
    public function __construct(
        private readonly Http $http,
        private readonly string $baseUrl,
        private readonly string $apiKey,
    ) {}

    public function publish(string $event, array $payload): void
    {
        $this->http
            ->withHeaders(['X-Api-Key' => $this->apiKey])
            ->timeout(5)
            ->acceptJson()
            ->post(rtrim($this->baseUrl, '/').'/api/notifications', [
                'event' => $event,
                'payload' => $payload,
            ])
            ->throw();
    }
}
