<?php

use Illuminate\Support\Facades\Route;
use Modules\Communities\Http\Controllers\CommunityController;
use Modules\Communities\Http\Controllers\MembershipController;
use Modules\Communities\Http\Controllers\Organizer\DashboardController;

Route::get('/communities', [CommunityController::class, 'index'])->name('communities.index');
Route::get('/communities/{community}', [CommunityController::class, 'show'])->name('communities.show');

Route::middleware('auth')->group(function () {
    Route::post('/communities/{community}/join', [MembershipController::class, 'store'])->name('communities.join');

    Route::get('/organizer', DashboardController::class)->name('organizer.home');
});
