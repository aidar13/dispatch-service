<?php

declare(strict_types=1);

namespace App\Actions;

use App\Contracts\VehicleRepository;
use App\Dispatching\EligibleVehicleFinder;
use App\Enums\OrderStatus;
use App\Exceptions\InvalidStatusTransition;
use App\Exceptions\ResourceNotFound;
use App\Exceptions\VehicleNotSuitable;
use App\Models\TransportOrder;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Collection;

final class AssignVehicle
{
    public function __construct(
        private readonly VehicleRepository $vehicles,
        private readonly EligibleVehicleFinder $finder,
        private readonly ChangeOrderStatus $changeStatus,
        private readonly ConnectionInterface $db,
    ) {}

    public function execute(TransportOrder $order, int $vehicleId): TransportOrder
    {
        if ($order->status !== OrderStatus::New) {
            throw InvalidStatusTransition::between($order->status, OrderStatus::Assigned);
        }

        return $this->db->transaction(function () use ($order, $vehicleId): TransportOrder {
            // Row lock serialises concurrent assignments of the same vehicle.
            $vehicle = $this->vehicles->findForUpdate($vehicleId)
                ?? throw ResourceNotFound::make('Vehicle', $vehicleId);

            $eligible = $this->finder->filter($order, new Collection([$vehicle]));

            if ($eligible->vehicles->isEmpty()) {
                throw VehicleNotSuitable::because(
                    ucfirst($eligible->rejectionReason($vehicle->id) ?? 'vehicle cannot take this order').'.',
                );
            }

            return $this->changeStatus->execute($order, OrderStatus::Assigned, $vehicle);
        });
    }
}
