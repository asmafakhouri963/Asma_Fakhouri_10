<?php

use Illuminate\Support\Facades\Route;
use Modules\Registrations\Http\Controllers\Api\RegistrationController;

// Prefix "api/v1" and name prefix "api.v1." are added by BaseModuleServiceProvider.

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me/registrations', [RegistrationController::class, 'index'])->name('registrations.index');

    Route::post('/events/{eventId}/registrations', [RegistrationController::class, 'store'])
        ->whereNumber('eventId')
        ->middleware('throttle:rsvp')
        ->name('registrations.store');

    Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])
        ->middleware('throttle:rsvp')
        ->name('registrations.destroy');
});
