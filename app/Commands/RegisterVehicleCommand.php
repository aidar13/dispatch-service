<?php

declare(strict_types=1);

namespace App\Commands;

use App\Contracts\Command;
use App\DTO\RegisterVehicleData;
use App\Models\Vehicle;

/** @implements Command<Vehicle> */
final readonly class RegisterVehicleCommand implements Command
{
    public function __construct(
        public RegisterVehicleData $data,
    ) {}
}
