<?php

use Illuminate\Support\Facades\Route;
use Modules\Events\Http\Controllers\Api\EventController;

// Prefix "api/v1" and name prefix "api.v1." are added by BaseModuleServiceProvider.

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
