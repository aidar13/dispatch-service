<?php

declare(strict_types=1);

namespace App\Dispatching\Strategies;

use App\Contracts\VehicleSelectionStrategy;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Support\Collection;

/** Smallest vehicle that still fits the cargo — keeps big trucks free for big orders. */
final class BestFitStrategy implements VehicleSelectionStrategy
{
    public function select(TransportOrder $order, Collection $candidates): ?Vehicle
    {
        return $candidates->sortBy([
            ['capacity_kg', 'asc'],
            ['id', 'asc'],
        ])->first();
    }
}
