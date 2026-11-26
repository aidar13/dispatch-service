<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\NotificationPublisher;
use App\Contracts\OrderRepository;
use App\Contracts\VehicleRepository;
use App\Contracts\VehicleSelectionStrategy;
use App\Notifications\HttpNotificationPublisher;
use App\Notifications\LogNotificationPublisher;
use App\Repositories\EloquentOrderRepository;
use App\Repositories\EloquentVehicleRepository;
use Illuminate\Http\Client\Factory as Http;
use Illuminate\Support\ServiceProvider;
use Psr\Log\LoggerInterface;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrderRepository::class, EloquentOrderRepository::class);
        $this->app->bind(VehicleRepository::class, EloquentVehicleRepository::class);

        $this->app->bind(VehicleSelectionStrategy::class, function ($app): VehicleSelectionStrategy {
            /** @var array<string, class-string<VehicleSelectionStrategy>> $map */
            $map   = config('dispatch.strategies');
            $class = $map[(string)config('dispatch.strategy')]
                ?? throw new \InvalidArgumentException('Unknown dispatch strategy: ' . config('dispatch.strategy'));

            return $app->make($class);
        });

        $this->app->bind(NotificationPublisher::class, function ($app): NotificationPublisher {
            $url = (string)config('dispatch.notifications.url');

            return $url === ''
                ? new LogNotificationPublisher($app->make(LoggerInterface::class))
                : new HttpNotificationPublisher(
                    $app->make(Http::class),
                    $url,
                    (string)config('dispatch.notifications.api_key'),
                );
        });
    }
}
