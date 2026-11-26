<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $transport_order_id
 * @property OrderStatus|null $from_status
 * @property OrderStatus $to_status
 */
class OrderStatusLog extends Model
{
    protected $fillable = ['transport_order_id', 'from_status', 'to_status'];

    protected function casts(): array
    {
        return [
            'from_status' => OrderStatus::class,
            'to_status'   => OrderStatus::class,
        ];
    }

    /** @return BelongsTo<TransportOrder, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(TransportOrder::class, 'transport_order_id');
    }
}
