<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\TransportOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/** @mixin TransportOrder */
#[OA\Schema(
    schema: 'Order',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 10),
        new OA\Property(property: 'number', type: 'string', example: 'TO-8F3K2LQA'),
        new OA\Property(property: 'type', type: 'string', enum: ['pickup', 'delivery']),
        new OA\Property(property: 'status', type: 'string', enum: ['new', 'assigned', 'in_progress', 'completed', 'cancelled']),
        new OA\Property(property: 'client_name', type: 'string', example: 'Northwind Trading'),
        new OA\Property(property: 'address', type: 'string', example: '12 Lake St, Springfield'),
        new OA\Property(property: 'weight_kg', type: 'integer', example: 450),
        new OA\Property(property: 'scheduled_from', type: 'string', format: 'date-time'),
        new OA\Property(property: 'scheduled_to', type: 'string', format: 'date-time'),
        new OA\Property(property: 'vehicle_id', type: 'integer', nullable: true),
        new OA\Property(property: 'vehicle', ref: '#/components/schemas/Vehicle', nullable: true),
    ],
)]
final class OrderResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'number'         => $this->number,
            'type'           => $this->type->value,
            'status'         => $this->status->value,
            'client_name'    => $this->client_name,
            'address'        => $this->address,
            'weight_kg'      => $this->weight_kg,
            'scheduled_from' => $this->scheduled_from->toIso8601String(),
            'scheduled_to'   => $this->scheduled_to->toIso8601String(),
            'vehicle_id'     => $this->vehicle_id,
            'vehicle'        => new VehicleResource($this->whenLoaded('vehicle')),
        ];
    }
}
