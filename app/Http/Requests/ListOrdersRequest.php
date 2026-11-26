<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\DTO\OrderFilterDTO;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ListOrdersRequest extends FormRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'status'     => ['sometimes', Rule::enum(OrderStatus::class)],
            'type'       => ['sometimes', Rule::enum(OrderType::class)],
            'vehicle_id' => ['sometimes', 'integer'],
            'per_page'   => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function toFilter(): OrderFilterDTO
    {
        return OrderFilterDTO::fromArray($this->validated());
    }
}
