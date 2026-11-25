<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\OrderStatus;

final class InvalidStatusTransition extends DispatchException
{
    public static function between(OrderStatus $from, OrderStatus $to): self
    {
        return new self("Cannot change order status from '{$from->value}' to '{$to->value}'.");
    }

    public function httpStatus(): int
    {
        return 409;
    }
}
