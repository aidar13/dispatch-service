<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\OrderType;
use Carbon\CarbonImmutable;

final readonly class CreateOrderDataDTO
{
    public function __construct(
        public OrderType $type,
        public string $clientName,
        public string $address,
        public int $weightKg,
        public CarbonImmutable $scheduledFrom,
        public CarbonImmutable $scheduledTo,
    ) {
    }

    /**
     * @param array{type: string, client_name: string, address: string, weight_kg: int|string, scheduled_from: string, scheduled_to: string} $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            OrderType::from($data['type']),
            $data['client_name'],
            $data['address'],
            (int)$data['weight_kg'],
            CarbonImmutable::parse($data['scheduled_from']),
            CarbonImmutable::parse($data['scheduled_to']),
        );
    }
}
