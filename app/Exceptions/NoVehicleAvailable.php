<?php

declare(strict_types=1);

namespace App\Exceptions;

final class NoVehicleAvailable extends DispatchException
{
    public function __construct()
    {
        parent::__construct('No suitable vehicle is available for the requested time window.');
    }

    public function httpStatus(): int
    {
        return 409;
    }
}
