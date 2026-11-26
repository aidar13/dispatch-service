<?php

declare(strict_types=1);

namespace App\Commands;

use App\Contracts\Command;
use App\DTO\CreateOrderData;
use App\Models\TransportOrder;

/** @implements Command<TransportOrder> */
final readonly class CreateOrderCommand implements Command
{
    public function __construct(
        public CreateOrderData $data,
    ) {}
}
