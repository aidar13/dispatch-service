<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\OrderStatus;
use App\Enums\OrderType;

final readonly class OrderFilterDTO
{
    public function __construct(
        public ?OrderStatus $status = null,
        public ?OrderType $type = null,
        public ?int $vehicleId = null,
        public int $perPage = 15,
    ) {
    }

    /**
     * @param array<string, mixed> $query
     */
    public static function fromArray(array $query): self
    {
        return new self(
            isset($query['status']) ? OrderStatus::from((string)$query['status']) : null,
            isset($query['type']) ? OrderType::from((string)$query['type']) : null,
            isset($query['vehicle_id']) ? (int)$query['vehicle_id'] : null,
            isset($query['per_page']) ? (int)$query['per_page'] : 15,
        );
    }
}
