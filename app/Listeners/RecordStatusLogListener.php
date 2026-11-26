<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\OrderStatusChangedEvent;
use App\Models\OrderStatusLog;

final class RecordStatusLogListener
{
    public function handle(OrderStatusChangedEvent $event): void
    {
        OrderStatusLog::query()->create([
            'transport_order_id' => $event->order->id,
            'from_status'        => $event->from,
            'to_status'          => $event->to,
        ]);
    }
}
