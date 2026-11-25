<?php

declare(strict_types=1);

namespace App\Actions;

use App\Contracts\OrderRepository;
use App\DTO\CreateOrderData;
use App\Enums\OrderStatus;
use App\Events\OrderStatusChanged;
use App\Models\TransportOrder;
use Illuminate\Contracts\Events\Dispatcher;

final class CreateOrder
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly Dispatcher $events,
    ) {}

    public function execute(CreateOrderData $data): TransportOrder
    {
        $order = $this->orders->create($data);

        $this->events->dispatch(new OrderStatusChanged($order, null, OrderStatus::New));

        return $order;
    }
}
