<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Jobs\PublishOrderNotification;

/** Cheap synchronous listener: it only enqueues the slow network call. */
final class QueueClientNotification
{
    public function handle(OrderStatusChanged $event): void
    {
        PublishOrderNotification::dispatch(
            'order.status_changed',
            [
                'order_number' => $event->order->number,
                'client_name' => $event->order->client_name,
                'from' => $event->from?->value,
                'to' => $event->to->value,
            ],
        );
    }
}
