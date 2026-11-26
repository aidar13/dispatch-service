<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/** @mixin Vehicle */
#[OA\Schema(
    schema: 'Vehicle',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'plate_number', type: 'string', example: '123ABC02'),
        new OA\Property(property: 'driver_name', type: 'string', example: 'Ivan Petrov'),
        new OA\Property(property: 'capacity_kg', type: 'integer', example: 3000),
        new OA\Property(property: 'status', type: 'string', enum: ['available', 'maintenance', 'offline']),
        new OA\Property(property: 'active_orders_count', type: 'integer', nullable: true),
        new OA\Property(property: 'active_orders', type: 'array', items: new OA\Items(ref: '#/components/schemas/Order'), nullable: true),
    ],
)]
final class VehicleResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'plate_number'        => $this->plate_number,
            'driver_name'         => $this->driver_name,
            'capacity_kg'         => $this->capacity_kg,
            'status'              => $this->status->value,
            'active_orders_count' => $this->whenCounted('activeOrders'),
            'active_orders'       => OrderResource::collection($this->whenLoaded('activeOrders')),
        ];
    }
}
