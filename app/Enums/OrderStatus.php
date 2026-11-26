<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case New        = 'new';
    case Assigned   = 'assigned';
    case InProgress = 'in_progress';
    case Completed  = 'completed';
    case Cancelled  = 'cancelled';

    /**
     * Statuses in which an order occupies a vehicle's schedule.
     *
     * @return list<self>
     */
    public static function active(): array
    {
        return [self::Assigned, self::InProgress];
    }

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::New                        => [self::Assigned, self::Cancelled],
            self::Assigned                   => [self::InProgress, self::New, self::Cancelled],
            self::InProgress                 => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }
}
