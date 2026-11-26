<?php

declare(strict_types=1);

namespace App\Handlers;

use App\Commands\RegisterVehicleCommand;
use App\Contracts\VehicleRepository;
use App\Models\Vehicle;

final readonly class RegisterVehicleHandler
{
    public function __construct(private VehicleRepository $vehicles)
    {
    }

    public function handle(RegisterVehicleCommand $command): Vehicle
    {
        $data = $command->data;

        return $this->vehicles->create($data);
    }
}
