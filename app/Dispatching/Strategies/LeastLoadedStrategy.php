<?php

declare(strict_types=1);

namespace App\Dispatching\Strategies;

use App\Contracts\VehicleSelectionStrategy;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Support\Collection;

/** Spreads work evenly: the vehicle with the fewest active orders wins. */
final class LeastLoadedStrategy implements VehicleSelectionStrategy
{
    public function select(TransportOrder $order, Collection $candidates): ?Vehicle
    {
        return $candidates->sortBy([
            ['active_orders_count', 'asc'],
            ['capacity_kg', 'asc'],
            ['id', 'asc'],
        ])->first();
    }
}
