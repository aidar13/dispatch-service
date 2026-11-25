<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\VehicleRepository;
use Illuminate\Contracts\View\View;

final class MonitoringPageController extends Controller
{
    public function __invoke(VehicleRepository $vehicles): View
    {
        return view('monitoring', ['fleet' => $vehicles->fleetWithActiveOrders()]);
    }
}
