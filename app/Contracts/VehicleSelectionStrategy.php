<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Support\Collection;

interface VehicleSelectionStrategy
{
    /**
     * Picks the best vehicle among already-eligible candidates.
     *
     * @param  Collection<int, Vehicle>  $candidates
     */
    public function select(TransportOrder $order, Collection $candidates): ?Vehicle;
}
