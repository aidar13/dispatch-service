<?php

declare(strict_types=1);

namespace App\Commands;

use App\Contracts\Command;
use App\Models\TransportOrder;

/**
 * Let the configured strategy choose the vehicle.
 *
 * @implements Command<TransportOrder>
 */
final readonly class AutoAssignVehicleCommand implements Command
{
    public function __construct(
        public TransportOrder $order,
    ) {
    }
}
