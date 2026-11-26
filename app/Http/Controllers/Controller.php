<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Dispatch Service API',
    description: 'Pickup/delivery orders, vehicle assignment and fleet monitoring (demo project, fictional data).',
)]
#[OA\SecurityScheme(securityScheme: 'ApiKey', type: 'apiKey', name: 'X-Api-Key', in: 'header')]
abstract class Controller
{
}
