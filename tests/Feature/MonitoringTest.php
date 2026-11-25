<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class MonitoringTest extends TestCase
{
    use RefreshDatabase;

    private function seedFleet(int $vehicles): void
    {
        Vehicle::factory()->count($vehicles)->create()->each(
            fn (Vehicle $v) => TransportOrder::factory()->count(3)
                ->withStatus(OrderStatus::Assigned)
                ->create(['vehicle_id' => $v->id]),
        );
    }

    private function countQueries(callable $call): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $call();

        return count(DB::getQueryLog());
    }

    public function test_fleet_endpoint_has_constant_query_count(): void
    {
        $this->seedFleet(2);
        $small = $this->countQueries(fn () => $this->getJson('/api/monitoring/fleet', ['X-Api-Key' => 'test-key'])->assertOk());

        $this->seedFleet(15);
        $large = $this->countQueries(fn () => $this->getJson('/api/monitoring/fleet', ['X-Api-Key' => 'test-key'])->assertOk());

        $this->assertSame($small, $large, 'Fleet endpoint must not issue N+1 queries.');
    }

    public function test_monitoring_page_renders_orders_without_n_plus_one(): void
    {
        $this->seedFleet(2);
        $small = $this->countQueries(fn () => $this->get('/monitoring')->assertOk());

        $this->seedFleet(10);
        $large = $this->countQueries(fn () => $this->get('/monitoring')->assertOk()->assertSee('assigned'));

        $this->assertSame($small, $large);
    }

    public function test_fleet_reports_active_orders_count(): void
    {
        $this->seedFleet(1);

        $this->getJson('/api/monitoring/fleet', ['X-Api-Key' => 'test-key'])
            ->assertJsonPath('data.0.active_orders_count', 3)
            ->assertJsonCount(3, 'data.0.active_orders');
    }
}
