<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Jobs\PublishOrderNotification;
use App\Models\TransportOrder;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

final class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, string> */
    private array $auth = ['X-Api-Key' => 'test-key'];

    public function test_requires_api_key(): void
    {
        $this->getJson('/api/orders')->assertUnauthorized();
    }

    public function test_creates_order_logs_status_and_queues_notification(): void
    {
        Queue::fake();

        $response = $this->postJson('/api/orders', [
            'type'           => 'pickup',
            'client_name'    => 'Northwind Trading',
            'address'        => '12 Lake St',
            'weight_kg'      => 400,
            'scheduled_from' => now()->addDay()->toIso8601String(),
            'scheduled_to'   => now()->addDay()->addHours(2)->toIso8601String(),
        ], $this->auth);

        $response->assertCreated()->assertJsonPath('data.status', 'new');
        $this->assertDatabaseCount('order_status_logs', 1);
        Queue::assertPushedOn('notifications', PublishOrderNotification::class);
    }

    public function test_validates_time_window(): void
    {
        $this->postJson('/api/orders', [
            'type'           => 'pickup', 'client_name' => 'A', 'address' => 'B', 'weight_kg' => 1,
            'scheduled_from' => now()->addDay()->toIso8601String(),
            'scheduled_to'   => now()->addHours(5)->toIso8601String(),
        ], $this->auth)->assertUnprocessable()->assertJsonValidationErrors('scheduled_to');
    }

    public function test_manual_assignment(): void
    {
        $order   = TransportOrder::factory()->create(['weight_kg' => 500]);
        $vehicle = Vehicle::factory()->withCapacity(1000)->create();

        $this->postJson("/api/orders/{$order->id}/assign", ['vehicle_id' => $vehicle->id], $this->auth)
            ->assertOk()
            ->assertJsonPath('data.status', 'assigned')
            ->assertJsonPath('data.vehicle_id', $vehicle->id);
    }

    public function test_rejects_vehicle_that_is_too_small(): void
    {
        $order   = TransportOrder::factory()->create(['weight_kg' => 2000]);
        $vehicle = Vehicle::factory()->withCapacity(1000)->create();

        $this->postJson("/api/orders/{$order->id}/assign", ['vehicle_id' => $vehicle->id], $this->auth)
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Vehicle capacity is below the order weight (2000 kg).');
    }

    public function test_rejects_schedule_conflict(): void
    {
        $vehicle = Vehicle::factory()->withCapacity(3000)->create();
        TransportOrder::factory()->withStatus(OrderStatus::Assigned)
            ->between('2030-01-01 10:00:00', '2030-01-01 12:00:00')
            ->create(['vehicle_id' => $vehicle->id, 'weight_kg' => 100]);
        $order = TransportOrder::factory()
            ->between('2030-01-01 11:00:00', '2030-01-01 13:00:00')->create(['weight_kg' => 100]);

        $this->postJson("/api/orders/{$order->id}/assign", ['vehicle_id' => $vehicle->id], $this->auth)
            ->assertUnprocessable();
    }

    public function test_auto_assignment_uses_best_fit(): void
    {
        $order = TransportOrder::factory()->create(['weight_kg' => 800]);
        Vehicle::factory()->withCapacity(10000)->create();
        $fit = Vehicle::factory()->withCapacity(1000)->create();
        Vehicle::factory()->withCapacity(500)->create();
        Vehicle::factory()->withCapacity(1000)->inMaintenance()->create();

        $this->postJson("/api/orders/{$order->id}/assign", [], $this->auth)
            ->assertOk()
            ->assertJsonPath('data.vehicle_id', $fit->id);
    }

    public function test_auto_assignment_without_candidates_returns_409(): void
    {
        $order = TransportOrder::factory()->create(['weight_kg' => 800]);

        $this->postJson("/api/orders/{$order->id}/assign", [], $this->auth)->assertStatus(409);
    }

    public function test_status_flow_and_invalid_transition(): void
    {
        $order   = TransportOrder::factory()->create();
        $vehicle = Vehicle::factory()->withCapacity(10000)->create();
        $this->postJson("/api/orders/{$order->id}/assign", ['vehicle_id' => $vehicle->id], $this->auth)->assertOk();

        $this->patchJson("/api/orders/{$order->id}/status", ['status' => 'in_progress'], $this->auth)->assertOk();
        $this->patchJson("/api/orders/{$order->id}/status", ['status' => 'completed'], $this->auth)->assertOk();
        $this->patchJson("/api/orders/{$order->id}/status", ['status' => 'cancelled'], $this->auth)->assertStatus(409);
        $this->assertDatabaseCount('order_status_logs', 3);
    }

    public function test_assigned_status_cannot_be_set_directly(): void
    {
        $order = TransportOrder::factory()->create();

        $this->patchJson("/api/orders/{$order->id}/status", ['status' => 'assigned'], $this->auth)
            ->assertUnprocessable();
    }

    public function test_unknown_order_returns_404(): void
    {
        $this->getJson('/api/orders/999', $this->auth)->assertNotFound();
    }

    public function test_list_filters_by_status(): void
    {
        TransportOrder::factory()->count(2)->create();
        TransportOrder::factory()->withStatus(OrderStatus::Cancelled)->create();

        $this->getJson('/api/orders?status=new', $this->auth)->assertOk()->assertJsonCount(2, 'data');
    }
}
