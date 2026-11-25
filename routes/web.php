<?php

declare(strict_types=1);

use App\Http\Controllers\MonitoringPageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/monitoring');
Route::get('/monitoring', MonitoringPageController::class)->name('monitoring');
