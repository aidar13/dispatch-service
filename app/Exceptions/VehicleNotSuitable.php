<?php

declare(strict_types=1);

namespace App\Exceptions;

final class VehicleNotSuitable extends DispatchException
{
    public static function because(string $reason): self
    {
        return new self($reason);
    }

    public function httpStatus(): int
    {
        return 422;
    }
}
