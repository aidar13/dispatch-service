<?php

declare(strict_types=1);

namespace App\Commands;

use App\Contracts\Command;
use App\DTO\CreateOrderDataDTO;
use App\Models\TransportOrder;

/** @implements Command<TransportOrder> */
final readonly class CreateOrderCommand implements Command
{
    public function __construct(
        public CreateOrderDataDTO $data,
    ) {
    }
}
