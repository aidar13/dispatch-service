<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use Carbon\CarbonImmutable;
use Database\Factories\TransportOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $number
 * @property OrderType $type
 * @property OrderStatus $status
 * @property string $client_name
 * @property string $address
 * @property int $weight_kg
 * @property CarbonImmutable $scheduled_from
 * @property CarbonImmutable $scheduled_to
 * @property int|null $vehicle_id
 * @property-read Vehicle|null $vehicle
 */
class TransportOrder extends Model
{
    /** @use HasFactory<TransportOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'number', 'type', 'status', 'client_name', 'address',
        'weight_kg', 'scheduled_from', 'scheduled_to', 'vehicle_id',
    ];

    protected function casts(): array
    {
        return [
            'type'           => OrderType::class,
            'status'         => OrderStatus::class,
            'weight_kg'      => 'integer',
            'scheduled_from' => 'immutable_datetime',
            'scheduled_to'   => 'immutable_datetime',
        ];
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return HasMany<OrderStatusLog, $this> */
    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->orderBy('id');
    }
}
