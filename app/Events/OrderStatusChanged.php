<?php

declare(strict_types=1);

namespace App\Events;

use App\Enums\OrderStatus;
use App\Models\TransportOrder;
use Illuminate\Foundation\Events\Dispatchable;

final class OrderStatusChanged
{
    use Dispatchable;

    public function __construct(
        public readonly TransportOrder $order,
        public readonly ?OrderStatus $from,
        public readonly OrderStatus $to,
    ) {}
}
