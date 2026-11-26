<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\RegisterVehicleDataDTO;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Collection;

interface VehicleRepository
{
    public function create(RegisterVehicleDataDTO $data): Vehicle;

    public function find(int $id): ?Vehicle;

    /** Loads the vehicle with a row lock; call inside a transaction. */
    public function findForUpdate(int $id): ?Vehicle;

    /**
     * Available vehicles, each with an `active_orders_count` attribute.
     *
     * @return Collection<int, Vehicle>
     */
    public function availableWithLoad(): Collection;

    /**
     * Whole fleet with active orders eager-loaded (2 queries regardless of fleet size).
     *
     * @return Collection<int, Vehicle>
     */
    public function fleetWithActiveOrders(): Collection;
}
