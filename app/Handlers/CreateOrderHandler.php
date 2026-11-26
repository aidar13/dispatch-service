<?php

declare(strict_types=1);

namespace App\Handlers;

use App\Commands\CreateOrderCommand;
use App\Contracts\OrderRepository;
use App\Enums\OrderStatus;
use App\Events\OrderStatusChanged;
use App\Models\TransportOrder;
use Illuminate\Contracts\Events\Dispatcher;

final class CreateOrderHandler
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly Dispatcher $events,
    ) {}

    public function handle(CreateOrderCommand $command): TransportOrder
    {
        $data = $command->data;

        $order = $this->orders->create($data);

        $this->events->dispatch(new OrderStatusChanged($order, null, OrderStatus::New));

        return $order;
    }
}
