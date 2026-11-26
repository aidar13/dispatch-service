<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\VehicleStatus;
use Database\Factories\VehicleFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $plate_number
 * @property string $driver_name
 * @property int $capacity_kg
 * @property VehicleStatus $status
 * @property-read int|null $active_orders_count
 * @property-read Collection<int, TransportOrder> $activeOrders
 */
class Vehicle extends Model
{
    /** @use HasFactory<VehicleFactory> */
    use HasFactory;

    protected $fillable = ['plate_number', 'driver_name', 'capacity_kg', 'status'];

    protected function casts(): array
    {
        return [
            'capacity_kg' => 'integer',
            'status'      => VehicleStatus::class,
        ];
    }

    /** @return HasMany<TransportOrder, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(TransportOrder::class);
    }

    /** @return HasMany<TransportOrder, $this> */
    public function activeOrders(): HasMany
    {
        return $this->orders()
            ->whereIn('status', array_map(static fn(OrderStatus $s) => $s->value, OrderStatus::active()))
            ->orderBy('scheduled_from');
    }

    public function canCarry(int $weightKg): bool
    {
        return $this->capacity_kg >= $weightKg;
    }
}
