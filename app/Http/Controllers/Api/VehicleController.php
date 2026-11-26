<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Commands\RegisterVehicleCommand;
use App\Contracts\CommandBus;
use App\Contracts\VehicleRepository;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterVehicleRequest;
use App\Http\Resources\VehicleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

final class VehicleController extends Controller
{
    public function __construct(private readonly CommandBus $bus)
    {
    }

    #[OA\Get(
        path: '/api/monitoring/fleet',
        summary: 'Fleet overview: every vehicle with its active orders (constant number of queries)',
        security: [['ApiKey' => []]],
        tags: ['Monitoring'],
        responses: [new OA\Response(response: 200, description: 'Vehicles with active orders')],
    )]
    public function fleet(VehicleRepository $vehicles): AnonymousResourceCollection
    {
        return VehicleResource::collection($vehicles->fleetWithActiveOrders());
    }

    #[OA\Post(
        path: '/api/vehicles',
        summary: 'Register a vehicle',
        security: [['ApiKey' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['plate_number', 'driver_name', 'capacity_kg'],
            properties: [
                new OA\Property(property: 'plate_number', type: 'string', example: '123ABC02'),
                new OA\Property(property: 'driver_name', type: 'string', example: 'Ivan Petrov'),
                new OA\Property(property: 'capacity_kg', type: 'integer', example: 3000),
            ],
        )),
        tags: ['Vehicles'],
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/Vehicle')),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function store(RegisterVehicleRequest $request): JsonResponse
    {
        return (new VehicleResource($this->bus->dispatch(new RegisterVehicleCommand($request->toDto()))))
            ->response()
            ->setStatusCode(201);
    }
}
