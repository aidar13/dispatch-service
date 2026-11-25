<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Models\OrderStatusLog;

final class RecordStatusLog
{
    public function handle(OrderStatusChanged $event): void
    {
        OrderStatusLog::query()->create([
            'transport_order_id' => $event->order->id,
            'from_status' => $event->from,
            'to_status' => $event->to,
        ]);
    }
}
