<?php

declare(strict_types=1);

namespace App\Providers;

use App\Bus\LaravelCommandBus;
use App\Commands\AssignVehicleCommand;
use App\Commands\AutoAssignVehicleCommand;
use App\Commands\ChangeOrderStatusCommand;
use App\Commands\CreateOrderCommand;
use App\Commands\RegisterVehicleCommand;
use App\Contracts\CommandBus;
use App\Handlers\AssignVehicleHandler;
use App\Handlers\AutoAssignVehicleHandler;
use App\Handlers\ChangeOrderStatusHandler;
use App\Handlers\CreateOrderHandler;
use App\Handlers\RegisterVehicleHandler;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Support\ServiceProvider;

final class CommandBusServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CommandBus::class, LaravelCommandBus::class);
    }

    public function boot(): void
    {
        $this->app->make(Dispatcher::class)->map([
            CreateOrderCommand::class       => CreateOrderHandler::class,
            RegisterVehicleCommand::class   => RegisterVehicleHandler::class,
            ChangeOrderStatusCommand::class => ChangeOrderStatusHandler::class,
            AssignVehicleCommand::class     => AssignVehicleHandler::class,
            AutoAssignVehicleCommand::class => AutoAssignVehicleHandler::class,
        ]);
    }
}
