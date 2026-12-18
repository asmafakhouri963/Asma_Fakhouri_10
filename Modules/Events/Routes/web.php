<?php

use Illuminate\Support\Facades\Route;
use Modules\Events\Http\Controllers\EventController;
use Modules\Events\Http\Controllers\Organizer\EventController as OrganizerEventController;

Route::redirect('/', '/events');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

/*
| Organizer dashboard. {community} is a plain id: this module does not use
| the Community model. {managedEvent} is bound in EventsServiceProvider so it
| includes drafts.
*/
Route::middleware(['auth', 'throttle:organizer-actions'])
    ->prefix('organizer')
    ->name('organizer.events.')
    ->group(function () {
        Route::get('/communities/{community}/events', [OrganizerEventController::class, 'index'])->whereNumber('community')->name('index');
        Route::get('/communities/{community}/events/create', [OrganizerEventController::class, 'create'])->whereNumber('community')->name('create');
        Route::post('/communities/{community}/events', [OrganizerEventController::class, 'store'])->whereNumber('community')->name('store');

        Route::get('/events/{managedEvent}/edit', [OrganizerEventController::class, 'edit'])->name('edit');
        Route::put('/events/{managedEvent}', [OrganizerEventController::class, 'update'])->name('update');
        Route::patch('/events/{managedEvent}/publish', [OrganizerEventController::class, 'publish'])->name('publish');
        Route::patch('/events/{managedEvent}/cancel', [OrganizerEventController::class, 'cancel'])->name('cancel');
    });
