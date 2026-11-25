<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Contracts\NotificationPublisher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class PublishOrderNotification implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 5;

    /**
     * @param  array<string, scalar|null>  $payload
     */
    public function __construct(
        private readonly string $event,
        private readonly array $payload,
    ) {
        $this->onQueue('notifications');
    }

    /** @return list<int> */
    public function backoff(): array
    {
        return [10, 60, 300];
    }

    public function handle(NotificationPublisher $publisher): void
    {
        $publisher->publish($this->event, $this->payload);
    }
}
