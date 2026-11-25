<?php

declare(strict_types=1);

namespace App\Actions;

use App\Contracts\VehicleRepository;
use App\DTO\RegisterVehicleData;
use App\Models\Vehicle;

final class RegisterVehicle
{
    public function __construct(private readonly VehicleRepository $vehicles) {}

    public function execute(RegisterVehicleData $data): Vehicle
    {
        return $this->vehicles->create($data);
    }
}
