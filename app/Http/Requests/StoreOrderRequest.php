<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\DTO\CreateOrderDataDTO;
use App\Enums\OrderType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreOrderRequest extends FormRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'type'           => ['required', Rule::enum(OrderType::class)],
            'client_name'    => ['required', 'string', 'max:255'],
            'address'        => ['required', 'string', 'max:500'],
            'weight_kg'      => ['required', 'integer', 'min:1', 'max:40000'],
            'scheduled_from' => ['required', 'date', 'after:now'],
            'scheduled_to'   => ['required', 'date', 'after:scheduled_from'],
        ];
    }

    public function toDto(): CreateOrderDataDTO
    {
        /** @var array{type: string, client_name: string, address: string, weight_kg: int, scheduled_from: string, scheduled_to: string} $data */
        $data = $this->validated();

        return CreateOrderDataDTO::fromArray($data);
    }
}
