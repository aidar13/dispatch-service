<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class RegisterVehicleDataDTO
{
    public function __construct(
        public string $plateNumber,
        public string $driverName,
        public int $capacityKg,
    ) {
    }

    /**
     * @param array{plate_number: string, driver_name: string, capacity_kg: int|string} $data
     */
    public static function fromArray(array $data): self
    {
        return new self($data['plate_number'], $data['driver_name'], (int)$data['capacity_kg']);
    }
}
