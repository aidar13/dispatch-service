<?php

declare(strict_types=1);

namespace App\Contracts;

interface NotificationPublisher
{
    /**
     * @param  array<string, scalar|null>  $payload
     */
    public function publish(string $event, array $payload): void;
}
