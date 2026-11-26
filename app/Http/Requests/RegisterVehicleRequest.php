<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\DTO\RegisterVehicleDataDTO;
use Illuminate\Foundation\Http\FormRequest;

final class RegisterVehicleRequest extends FormRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'driver_name'  => ['required', 'string', 'max:255'],
            'capacity_kg'  => ['required', 'integer', 'min:100', 'max:40000'],
        ];
    }

    public function toDto(): RegisterVehicleDataDTO
    {
        /** @var array{plate_number: string, driver_name: string, capacity_kg: int} $data */
        $data = $this->validated();

        return RegisterVehicleDataDTO::fromArray($data);
    }
}
