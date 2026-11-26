<?php

declare(strict_types=1);

namespace App\Dispatching\Pipeline;

use App\Contracts\OrderRepository;
use App\Dispatching\CandidateSet;
use App\Models\Vehicle;
use Closure;

final readonly class HasNoScheduleConflict
{
    public function __construct(private OrderRepository $orders)
    {
    }

    public function __invoke(CandidateSet $set, Closure $next): mixed
    {
        // One query for the whole candidate list instead of one per vehicle.
        $busy = $this->orders->busyVehicleIds(
            array_values($set->vehicles->map(static fn(Vehicle $v): int => $v->id)->all()),
            $set->order->scheduled_from,
            $set->order->scheduled_to,
        );

        $set->retain(
            static fn(Vehicle $v): bool => !in_array($v->id, $busy, true),
            'vehicle already has an order in this time window',
        );

        return $next($set);
    }
}
