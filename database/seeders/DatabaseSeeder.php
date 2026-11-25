<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = Vehicle::factory()->count(6)->create();
        Vehicle::factory()->inMaintenance()->create();

        TransportOrder::factory()->count(8)->create();

        // A few orders already in work so the monitoring page has something to show.
        foreach ($vehicles->take(3) as $i => $vehicle) {
            $start = now()->addDays(1)->setTime(9 + $i * 3, 0);
            TransportOrder::factory()
                ->withStatus($i === 0 ? OrderStatus::InProgress : OrderStatus::Assigned)
                ->between($start->toDateTimeString(), $start->addHours(2)->toDateTimeString())
                ->state(['vehicle_id' => $vehicle->id, 'weight_kg' => min(500, $vehicle->capacity_kg)])
                ->create();
        }
    }
}
