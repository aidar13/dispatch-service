<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Contracts\NotificationPublisher;
use Psr\Log\LoggerInterface;

/** Local/dev fallback used when no notification service URL is configured. */
final readonly class LogNotificationPublisher implements NotificationPublisher
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function publish(string $event, array $payload): void
    {
        $this->logger->info('notification', ['event' => $event, 'payload' => $payload]);
    }
}
