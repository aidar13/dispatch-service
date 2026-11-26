<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Dispatching\Strategies\BestFitStrategy;
use App\Dispatching\Strategies\LeastLoadedStrategy;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use PHPUnit\Framework\TestCase;

final class SelectionStrategyTest extends TestCase
{
    private function vehicle(int $id, int $capacity, int $load): Vehicle
    {
        $v     = new Vehicle(['capacity_kg' => $capacity]);
        $v->id = $id;
        $v->setAttribute('active_orders_count', $load);

        return $v;
    }

    public function test_best_fit_picks_smallest_capacity(): void
    {
        $candidates = collect([$this->vehicle(1, 5000, 0), $this->vehicle(2, 1500, 3), $this->vehicle(3, 3000, 0)]);

        $chosen = (new BestFitStrategy)->select(new TransportOrder, $candidates);

        $this->assertSame(2, $chosen?->id);
    }

    public function test_least_loaded_picks_fewest_orders_then_smallest(): void
    {
        $candidates = collect([$this->vehicle(1, 5000, 1), $this->vehicle(2, 3000, 1), $this->vehicle(3, 9000, 4)]);

        $chosen = (new LeastLoadedStrategy)->select(new TransportOrder, $candidates);

        $this->assertSame(2, $chosen?->id);
    }

    public function test_returns_null_without_candidates(): void
    {
        $this->assertNull((new BestFitStrategy)->select(new TransportOrder, collect()));
    }
}
