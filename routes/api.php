<?php

use Illuminate\Support\Facades\Route;
use Multek\Nps\Http\Controllers\NpsController;

Route::middleware(config('nps.route_middleware', ['api', 'auth:sanctum']))
    ->prefix(config('nps.route_prefix', 'api/nps'))
    ->group(function () {
        Route::get('/current', [NpsController::class, 'current'])->name('nps.current');
        Route::post('/{survey}/respond', [NpsController::class, 'respond'])->name('nps.respond');
        Route::post('/{survey}/dismiss', [NpsController::class, 'dismiss'])->name('nps.dismiss');
    });
