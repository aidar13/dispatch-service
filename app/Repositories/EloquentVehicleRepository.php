<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\VehicleRepository;
use App\DTO\RegisterVehicleDataDTO;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Collection;

final class EloquentVehicleRepository implements VehicleRepository
{
    public function create(RegisterVehicleDataDTO $data): Vehicle
    {
        return Vehicle::query()->create([
            'plate_number' => $data->plateNumber,
            'driver_name'  => $data->driverName,
            'capacity_kg'  => $data->capacityKg,
            'status'       => VehicleStatus::Available,
        ]);
    }

    public function find(int $id): ?Vehicle
    {
        return Vehicle::query()->find($id);
    }

    public function findForUpdate(int $id): ?Vehicle
    {
        return Vehicle::query()->lockForUpdate()->find($id);
    }

    public function availableWithLoad(): Collection
    {
        return Vehicle::query()
            ->where('status', VehicleStatus::Available)
            ->withCount('activeOrders')
            ->orderBy('id')
            ->get();
    }

    public function fleetWithActiveOrders(): Collection
    {
        return Vehicle::query()
            ->with('activeOrders')
            ->withCount('activeOrders')
            ->orderBy('plate_number')
            ->get();
    }
}
