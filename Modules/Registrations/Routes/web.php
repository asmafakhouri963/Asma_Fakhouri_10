<?php

use Illuminate\Support\Facades\Route;
use Modules\Registrations\Http\Controllers\Organizer\RegistrantsController;
use Modules\Registrations\Http\Controllers\RegistrationController;

Route::middleware('auth')->group(function () {
    Route::post('/events/{eventId}/registrations', [RegistrationController::class, 'store'])
        ->whereNumber('eventId')
        ->middleware('throttle:rsvp')
        ->name('registrations.store');

    Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])
        ->middleware('throttle:rsvp')
        ->name('registrations.destroy');

    Route::get('/my/registrations', [RegistrationController::class, 'mine'])->name('registrations.mine');

    Route::middleware('throttle:organizer-actions')
        ->prefix('organizer/events/{eventId}')
        ->whereNumber('eventId')
        ->name('organizer.registrations.')
        ->group(function () {
            Route::get('/registrations', [RegistrantsController::class, 'index'])->name('index');
            Route::post('/check-in', [RegistrantsController::class, 'checkIn'])->name('check-in');
        });
});
