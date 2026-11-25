<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AssignVehicleRequest extends FormRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        // Omit vehicle_id to let the configured strategy pick one automatically.
        return ['vehicle_id' => ['nullable', 'integer', 'min:1']];
    }

    public function vehicleId(): ?int
    {
        $id = $this->validated('vehicle_id');

        return $id === null ? null : (int) $id;
    }
}
