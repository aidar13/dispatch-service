<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Commands\AssignVehicleCommand;
use App\Commands\AutoAssignVehicleCommand;
use App\Commands\ChangeOrderStatusCommand;
use App\Commands\CreateOrderCommand;
use App\Contracts\CommandBus;
use App\Contracts\OrderRepository;
use App\Exceptions\ResourceNotFound;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignVehicleRequest;
use App\Http\Requests\ChangeStatusRequest;
use App\Http\Requests\ListOrdersRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\TransportOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

final class OrderController extends Controller
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly CommandBus $bus,
    ) {
    }

    #[OA\Get(
        path: '/api/orders',
        summary: 'List orders',
        security: [['ApiKey' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'type', in: 'query', schema: new OA\Schema(type: 'string', enum: ['pickup', 'delivery'])),
            new OA\Parameter(name: 'vehicle_id', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', maximum: 100)),
        ],
        responses: [new OA\Response(response: 200, description: 'Paginated orders')],
    )]
    public function index(ListOrdersRequest $request): AnonymousResourceCollection
    {
        return OrderResource::collection($this->orders->paginate($request->toFilter()));
    }

    #[OA\Post(
        path: '/api/orders',
        summary: 'Create a pickup/delivery order',
        security: [['ApiKey' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['type', 'client_name', 'address', 'weight_kg', 'scheduled_from', 'scheduled_to'],
            properties: [
                new OA\Property(property: 'type', type: 'string', enum: ['pickup', 'delivery']),
                new OA\Property(property: 'client_name', type: 'string', example: 'Northwind Trading'),
                new OA\Property(property: 'address', type: 'string', example: '12 Lake St, Springfield'),
                new OA\Property(property: 'weight_kg', type: 'integer', example: 450),
                new OA\Property(property: 'scheduled_from', type: 'string', format: 'date-time'),
                new OA\Property(property: 'scheduled_to', type: 'string', format: 'date-time'),
            ],
        )),
        tags: ['Orders'],
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/Order')),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function store(StoreOrderRequest $request): JsonResponse
    {
        return (new OrderResource($this->bus->dispatch(new CreateOrderCommand($request->toDto()))))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/orders/{id}',
        summary: 'Get an order',
        security: [['ApiKey' => []]],
        tags: ['Orders'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Order', content: new OA\JsonContent(ref: '#/components/schemas/Order')),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function show(int $id): OrderResource
    {
        return new OrderResource($this->findOrFail($id));
    }

    #[OA\Post(
        path: '/api/orders/{id}/assign',
        summary: 'Assign a vehicle (explicit vehicle_id, or automatic when omitted)',
        security: [['ApiKey' => []]],
        requestBody: new OA\RequestBody(content: new OA\JsonContent(properties: [
            new OA\Property(property: 'vehicle_id', type: 'integer', nullable: true, example: 1),
        ])),
        tags: ['Orders'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Assigned', content: new OA\JsonContent(ref: '#/components/schemas/Order')),
            new OA\Response(response: 409, description: 'Wrong order status / no vehicle available'),
            new OA\Response(response: 422, description: 'Vehicle is not suitable'),
        ],
    )]
    public function assign(int $id, AssignVehicleRequest $request): OrderResource
    {
        $order     = $this->findOrFail($id);
        $vehicleId = $request->vehicleId();

        return new OrderResource(
            $this->bus->dispatch(
                $vehicleId === null ? new AutoAssignVehicleCommand($order) : new AssignVehicleCommand($order, $vehicleId),
            ),
        );
    }

    #[OA\Patch(
        path: '/api/orders/{id}/status',
        summary: 'Move an order through its lifecycle',
        security: [['ApiKey' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['status'],
            properties: [new OA\Property(property: 'status', type: 'string', enum: ['new', 'in_progress', 'completed', 'cancelled'])],
        )),
        tags: ['Orders'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/Order')),
            new OA\Response(response: 409, description: 'Transition not allowed'),
        ],
    )]
    public function changeStatus(int $id, ChangeStatusRequest $request): OrderResource
    {
        return new OrderResource($this->bus->dispatch(new ChangeOrderStatusCommand($this->findOrFail($id), $request->status())));
    }

    private function findOrFail(int $id): TransportOrder
    {
        return $this->orders->find($id) ?? throw ResourceNotFound::make('Order', $id);
    }
}
