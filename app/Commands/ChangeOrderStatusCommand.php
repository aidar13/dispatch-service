<?php

declare(strict_types=1);

namespace App\Commands;

use App\Contracts\Command;
use App\Enums\OrderStatus;
use App\Models\TransportOrder;
use App\Models\Vehicle;

/**
 * The vehicle is required only when moving to "assigned".
 *
 * @implements Command<TransportOrder>
 */
final readonly class ChangeOrderStatusCommand implements Command
{
    public function __construct(
        public TransportOrder $order,
        public OrderStatus $to,
        public ?Vehicle $vehicle = null,
    ) {
    }
}
