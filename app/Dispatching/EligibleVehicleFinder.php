<?php

declare(strict_types=1);

namespace App\Dispatching;

use App\Dispatching\Pipeline\FitsCapacity;
use App\Dispatching\Pipeline\HasNoScheduleConflict;
use App\Dispatching\Pipeline\OnlyAvailableVehicles;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Collection;

/**
 * Single source of truth for "can this vehicle take this order?".
 * Used by both manual and automatic assignment (DRY).
 */
final readonly class EligibleVehicleFinder
{
    public function __construct(private Pipeline $pipeline)
    {
    }

    /**
     * @param Collection<int, Vehicle> $vehicles
     */
    public function filter(TransportOrder $order, Collection $vehicles): CandidateSet
    {
        /** @var CandidateSet $result */
        $result = $this->pipeline
            ->send(new CandidateSet($order, $vehicles))
            ->through([
                OnlyAvailableVehicles::class,
                FitsCapacity::class,
                HasNoScheduleConflict::class,
            ])
            ->thenReturn();

        return $result;
    }
}
