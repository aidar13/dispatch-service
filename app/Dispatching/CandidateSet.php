<?php

declare(strict_types=1);

namespace App\Dispatching;

use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Support\Collection;

/** Passable of the eligibility pipeline: the order plus the vehicles still in the race. */
final class CandidateSet
{
    /** @var array<int, string> vehicle id => reason it was rejected */
    private array $rejections = [];

    /**
     * @param Collection<int, Vehicle> $vehicles
     */
    public function __construct(
        public readonly TransportOrder $order,
        public Collection $vehicles,
    ) {
    }

    /**
     * Keeps only vehicles accepted by $keep; rejected ones are recorded with $reason.
     *
     * @param callable(Vehicle): bool $keep
     */
    public function retain(callable $keep, string $reason): void
    {
        $dropped = $this->vehicles->reject($keep);

        foreach ($dropped as $vehicle) {
            $this->rejections[$vehicle->id] = $reason;
        }

        $this->vehicles = $this->vehicles->filter($keep)->values();
    }

    public function rejectionReason(int $vehicleId): ?string
    {
        return $this->rejections[$vehicleId] ?? null;
    }
}
