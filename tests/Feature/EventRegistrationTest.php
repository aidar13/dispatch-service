<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Events\OrderStatusChangedEvent;
use App\Jobs\PublishOrderNotification;
use App\Models\TransportOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

final class EventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** Exactly once each: one log row and one notification per status change. */
    public function test_status_change_is_logged_and_notified_exactly_once(): void
    {
        $order = TransportOrder::factory()->create();
        Queue::fake();

        Event::dispatch(new OrderStatusChangedEvent($order, null, OrderStatus::New));

        Queue::assertPushed(PublishOrderNotification::class, 1);
        $this->assertDatabaseCount('order_status_logs', 1);
    }
}
