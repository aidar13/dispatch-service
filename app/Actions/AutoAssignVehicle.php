<?php

declare(strict_types=1);

namespace App\Actions;

use App\Contracts\VehicleRepository;
use App\Contracts\VehicleSelectionStrategy;
use App\Dispatching\EligibleVehicleFinder;
use App\Enums\OrderStatus;
use App\Exceptions\InvalidStatusTransition;
use App\Exceptions\NoVehicleAvailable;
use App\Models\TransportOrder;

final class AutoAssignVehicle
{
    public function __construct(
        private readonly VehicleRepository $vehicles,
        private readonly EligibleVehicleFinder $finder,
        private readonly VehicleSelectionStrategy $strategy,
        private readonly AssignVehicle $assign,
    ) {}

    public function execute(TransportOrder $order): TransportOrder
    {
        if ($order->status !== OrderStatus::New) {
            throw InvalidStatusTransition::between($order->status, OrderStatus::Assigned);
        }

        $eligible = $this->finder->filter($order, $this->vehicles->availableWithLoad());
        $chosen = $this->strategy->select($order, $eligible->vehicles) ?? throw new NoVehicleAvailable;

        // Re-validated under a row lock inside AssignVehicle (guards against races).
        return $this->assign->execute($order, $chosen->id);
    }
}
