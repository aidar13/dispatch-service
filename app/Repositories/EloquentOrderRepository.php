<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\OrderRepository;
use App\DTO\CreateOrderDataDTO;
use App\DTO\OrderFilterDTO;
use App\Enums\OrderStatus;
use App\Models\TransportOrder;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

final class EloquentOrderRepository implements OrderRepository
{
    public function create(CreateOrderDataDTO $data): TransportOrder
    {
        return TransportOrder::query()->create([
            'number'         => 'TO-' . strtoupper(Str::random(8)),
            'type'           => $data->type,
            'status'         => OrderStatus::New,
            'client_name'    => $data->clientName,
            'address'        => $data->address,
            'weight_kg'      => $data->weightKg,
            'scheduled_from' => $data->scheduledFrom,
            'scheduled_to'   => $data->scheduledTo,
        ]);
    }

    public function find(int $id): ?TransportOrder
    {
        return TransportOrder::query()->with('vehicle')->find($id);
    }

    public function paginate(OrderFilterDTO $filter): LengthAwarePaginator
    {
        return TransportOrder::query()
            ->with('vehicle')
            ->when($filter->status, fn($q, OrderStatus $s) => $q->where('status', $s))
            ->when($filter->type, fn($q, $t) => $q->where('type', $t))
            ->when($filter->vehicleId, fn($q, int $id) => $q->where('vehicle_id', $id))
            ->orderBy('scheduled_from')
            ->paginate($filter->perPage);
    }

    public function updateStatus(TransportOrder $order, OrderStatus $status, ?int $vehicleId): TransportOrder
    {
        $order->forceFill(['status' => $status, 'vehicle_id' => $vehicleId])->save();

        return $order->load('vehicle');
    }

    public function busyVehicleIds(array $vehicleIds, CarbonImmutable $from, CarbonImmutable $to): array
    {
        if ($vehicleIds === []) {
            return [];
        }

        /** @var list<int> $ids */
        $ids = TransportOrder::query()
            ->whereIn('vehicle_id', $vehicleIds)
            ->whereIn('status', array_map(static fn(OrderStatus $s) => $s->value, OrderStatus::active()))
            ->where('scheduled_from', '<', $to)
            ->where('scheduled_to', '>', $from)
            ->distinct()
            ->pluck('vehicle_id')
            ->map(static fn($id) => (int)$id)
            ->all();

        return $ids;
    }
}
