<?php

declare(strict_types=1);

namespace App\Enums;

enum VehicleStatus: string
{
    case Available   = 'available';
    case Maintenance = 'maintenance';
    case Offline     = 'offline';
}
