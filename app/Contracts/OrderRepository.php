<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\CreateOrderDataDTO;
use App\DTO\OrderFilterDTO;
use App\Enums\OrderStatus;
use App\Models\TransportOrder;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepository
{
    public function create(CreateOrderDataDTO $data): TransportOrder;

    public function find(int $id): ?TransportOrder;

    /** @return LengthAwarePaginator<int, TransportOrder> */
    public function paginate(OrderFilterDTO $filter): LengthAwarePaginator;

    public function updateStatus(TransportOrder $order, OrderStatus $status, ?int $vehicleId): TransportOrder;

    /**
     * IDs of vehicles that already have an active order overlapping the given window.
     *
     * @param list<int> $vehicleIds
     * @return list<int>
     */
    public function busyVehicleIds(array $vehicleIds, CarbonImmutable $from, CarbonImmutable $to): array;
}
