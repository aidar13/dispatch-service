<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\OrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class OrderStatusTest extends TestCase
{
    /** @return array<string, array{OrderStatus, OrderStatus, bool}> */
    public static function transitions(): array
    {
        return [
            'new -> assigned'         => [OrderStatus::New, OrderStatus::Assigned, true],
            'new -> completed'        => [OrderStatus::New, OrderStatus::Completed, false],
            'assigned -> in progress' => [OrderStatus::Assigned, OrderStatus::InProgress, true],
            'in progress -> new'      => [OrderStatus::InProgress, OrderStatus::New, false],
            'completed -> cancelled'  => [OrderStatus::Completed, OrderStatus::Cancelled, false],
        ];
    }

    #[DataProvider('transitions')]
    public function test_transition_rules(OrderStatus $from, OrderStatus $to, bool $allowed): void
    {
        $this->assertSame($allowed, $from->canTransitionTo($to));
    }

    public function test_final_statuses(): void
    {
        $this->assertTrue(OrderStatus::Completed->isFinal());
        $this->assertTrue(OrderStatus::Cancelled->isFinal());
        $this->assertFalse(OrderStatus::New->isFinal());
    }
}
