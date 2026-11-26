<?php

declare(strict_types=1);

namespace App\Events;

use App\Enums\OrderStatus;
use App\Models\TransportOrder;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class OrderStatusChangedEvent
{
    use Dispatchable;

    public function __construct(
        public TransportOrder $order,
        public ?OrderStatus $from,
        public OrderStatus $to,
    ) {
    }
}
