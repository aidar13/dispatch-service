<?php

declare(strict_types=1);

namespace App\Actions;

use App\Contracts\OrderRepository;
use App\Enums\OrderStatus;
use App\Events\OrderStatusChanged;
use App\Exceptions\InvalidStatusTransition;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Contracts\Events\Dispatcher;

/** The only place where an order's status (and its vehicle link) may change. */
final class ChangeOrderStatus
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly Dispatcher $events,
    ) {}

    public function execute(TransportOrder $order, OrderStatus $to, ?Vehicle $vehicle = null): TransportOrder
    {
        $from = $order->status;

        if (! $from->canTransitionTo($to)) {
            throw InvalidStatusTransition::between($from, $to);
        }

        $vehicleId = match ($to) {
            OrderStatus::Assigned => ($vehicle ?? throw new \LogicException('A vehicle is required to assign an order.'))->id,
            OrderStatus::New => null,
            default => $order->vehicle_id,
        };

        $updated = $this->orders->updateStatus($order, $to, $vehicleId);

        $this->events->dispatch(new OrderStatusChanged($updated, $from, $to));

        return $updated;
    }
}
