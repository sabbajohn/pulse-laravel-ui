<?php

use Illuminate\Support\Facades\Route;
use Sabbajohn\PulseLaravelUi\Http\Controllers\PulseUiPageController;

if (config('pulse-ui.enabled')) {
    Route::middleware(config('pulse-ui.middleware', ['web', 'auth']))
        ->prefix(config('pulse-ui.route_prefix', 'pulse-ui'))
        ->name('pulse-ui.')
        ->group(function () {
            Route::get('/', PulseUiPageController::class)->name('index');
        });
}
