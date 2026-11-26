<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\TransportOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TransportOrder> */
class TransportOrderFactory extends Factory
{
    protected $model = TransportOrder::class;

    public function definition(): array
    {
        $from = fake()->dateTimeBetween('+1 day', '+7 days');

        return [
            'number'         => 'TO-' . fake()->unique()->numerify('######'),
            'type'           => fake()->randomElement(OrderType::cases()),
            'status'         => OrderStatus::New,
            'client_name'    => fake()->company(),
            'address'        => fake()->streetAddress() . ', ' . fake()->city(),
            'weight_kg'      => fake()->numberBetween(50, 2000),
            'scheduled_from' => $from,
            'scheduled_to'   => (clone $from)->modify('+2 hours'),
        ];
    }

    public function withStatus(OrderStatus $status): self
    {
        return $this->state(['status' => $status]);
    }

    public function between(string $from, string $to): self
    {
        return $this->state(['scheduled_from' => $from, 'scheduled_to' => $to]);
    }
}
