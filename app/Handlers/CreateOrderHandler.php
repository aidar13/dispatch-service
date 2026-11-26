<?php

declare(strict_types=1);

namespace App\Handlers;

use App\Commands\CreateOrderCommand;
use App\Contracts\OrderRepository;
use App\Enums\OrderStatus;
use App\Events\OrderStatusChangedEvent;
use App\Models\TransportOrder;
use Illuminate\Contracts\Events\Dispatcher;

final readonly class CreateOrderHandler
{
    public function __construct(
        private OrderRepository $orders,
        private Dispatcher $events,
    ) {
    }

    public function handle(CreateOrderCommand $command): TransportOrder
    {
        $data = $command->data;

        $order = $this->orders->create($data);

        $this->events->dispatch(new OrderStatusChangedEvent($order, null, OrderStatus::New));

        return $order;
    }
}
