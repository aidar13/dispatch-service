<?php

declare(strict_types=1);

namespace App\Handlers;

use App\Commands\AssignVehicleCommand;
use App\Commands\AutoAssignVehicleCommand;
use App\Contracts\CommandBus;
use App\Contracts\VehicleRepository;
use App\Contracts\VehicleSelectionStrategy;
use App\Dispatching\EligibleVehicleFinder;
use App\Enums\OrderStatus;
use App\Exceptions\InvalidStatusTransition;
use App\Exceptions\NoVehicleAvailable;
use App\Models\TransportOrder;

final class AutoAssignVehicleHandler
{
    public function __construct(
        private readonly VehicleRepository $vehicles,
        private readonly EligibleVehicleFinder $finder,
        private readonly VehicleSelectionStrategy $strategy,
        private readonly CommandBus $bus,
    ) {}

    public function handle(AutoAssignVehicleCommand $command): TransportOrder
    {
        $order = $command->order;

        if ($order->status !== OrderStatus::New) {
            throw InvalidStatusTransition::between($order->status, OrderStatus::Assigned);
        }

        $eligible = $this->finder->filter($order, $this->vehicles->availableWithLoad());
        $chosen = $this->strategy->select($order, $eligible->vehicles) ?? throw new NoVehicleAvailable;

        // Re-validated under a row lock inside AssignVehicleHandler (guards against races).
        return $this->bus->dispatch(new AssignVehicleCommand($order, $chosen->id));
    }
}
