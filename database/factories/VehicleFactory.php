<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Vehicle> */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'plate_number' => strtoupper(fake()->unique()->bothify('###???##')),
            'driver_name'  => fake()->name(),
            'capacity_kg'  => fake()->randomElement([1000, 1500, 3000, 5000, 10000]),
            'status'       => VehicleStatus::Available,
        ];
    }

    public function withCapacity(int $kg): self
    {
        return $this->state(['capacity_kg' => $kg]);
    }

    public function inMaintenance(): self
    {
        return $this->state(['status' => VehicleStatus::Maintenance]);
    }
}
