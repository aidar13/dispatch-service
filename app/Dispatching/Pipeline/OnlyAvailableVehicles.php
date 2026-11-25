<?php

declare(strict_types=1);

namespace App\Dispatching\Pipeline;

use App\Dispatching\CandidateSet;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use Closure;

final class OnlyAvailableVehicles
{
    public function __invoke(CandidateSet $set, Closure $next): mixed
    {
        $set->retain(
            static fn (Vehicle $v): bool => $v->status === VehicleStatus::Available,
            'vehicle is not available (maintenance or offline)',
        );

        return $next($set);
    }
}
