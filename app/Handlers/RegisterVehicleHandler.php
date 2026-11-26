<?php

declare(strict_types=1);

namespace App\Handlers;

use App\Commands\RegisterVehicleCommand;
use App\Contracts\VehicleRepository;
use App\Models\Vehicle;

final class RegisterVehicleHandler
{
    public function __construct(private readonly VehicleRepository $vehicles) {}

    public function handle(RegisterVehicleCommand $command): Vehicle
    {
        $data = $command->data;

        return $this->vehicles->create($data);
    }
}
