<?php

declare(strict_types=1);

namespace App\Dispatching\Pipeline;

use App\Dispatching\CandidateSet;
use App\Models\Vehicle;
use Closure;

final class FitsCapacity
{
    public function __invoke(CandidateSet $set, Closure $next): mixed
    {
        $weight = $set->order->weight_kg;

        $set->retain(
            static fn (Vehicle $v): bool => $v->canCarry($weight),
            "vehicle capacity is below the order weight ({$weight} kg)",
        );

        return $next($set);
    }
}
