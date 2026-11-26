<?php

declare(strict_types=1);

namespace App\Commands;

use App\Contracts\Command;
use App\Models\TransportOrder;

/** @implements Command<TransportOrder> */
final readonly class AssignVehicleCommand implements Command
{
    public function __construct(
        public TransportOrder $order,
        public int $vehicleId,
    ) {
    }
}
