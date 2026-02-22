<?php

use App\Http\Controllers\Architecture\ModuleZeroBlueprintController;
use App\Http\Controllers\CompanyContextController;
use App\Http\Controllers\Fleet\TruckController;
use App\Http\Controllers\Operations\LogisticsRequestController;
use App\Http\Controllers\Operations\TripController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tracking\TrackingController;
use App\Http\Controllers\Settlement\SettlementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/module-0/blueprint', ModuleZeroBlueprintController::class)->name('architecture.module-0.blueprint');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/company-context', [CompanyContextController::class, 'select'])->name('company-context.select');
    Route::post('/company-context', [CompanyContextController::class, 'switch'])->name('company-context.switch');

    Route::middleware('company.context')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::get('/fleet/trucks', [TruckController::class, 'index'])->name('fleet.trucks.index');
        Route::get('/fleet/trucks/create', [TruckController::class, 'create'])->name('fleet.trucks.create');
        Route::post('/fleet/trucks', [TruckController::class, 'store'])->name('fleet.trucks.store');
        Route::get('/fleet/trucks/{truck}', [TruckController::class, 'show'])->name('fleet.trucks.show');
        Route::post('/fleet/trucks/{truck}/availability', [TruckController::class, 'addAvailabilityWindow'])->name('fleet.trucks.availability.store');

        Route::get('/operations/requests', [LogisticsRequestController::class, 'index'])->name('operations.requests.index');
        Route::get('/operations/requests/create', [LogisticsRequestController::class, 'create'])->name('operations.requests.create');
        Route::post('/operations/requests', [LogisticsRequestController::class, 'store'])->name('operations.requests.store');
        Route::get('/operations/requests/{requestModel}', [LogisticsRequestController::class, 'show'])->name('operations.requests.show');
        Route::post('/operations/requests/{requestModel}/quotes', [LogisticsRequestController::class, 'createQuote'])->name('operations.requests.quotes.store');
        Route::post('/operations/requests/{requestModel}/booking', [LogisticsRequestController::class, 'createBooking'])->name('operations.requests.booking.store');

        Route::get('/operations/trips', [TripController::class, 'index'])->name('operations.trips.index');
        Route::get('/operations/bookings/{booking}/trip/create', [TripController::class, 'create'])->name('operations.trips.create');
        Route::post('/operations/bookings/{booking}/trip', [TripController::class, 'store'])->name('operations.trips.store');
        Route::get('/operations/trips/{trip}', [TripController::class, 'show'])->name('operations.trips.show');
        Route::post('/operations/trips/{trip}/transition', [TripController::class, 'transition'])->name('operations.trips.transition');
        Route::post('/operations/trips/{trip}/events', [TripController::class, 'manualEvent'])->name('operations.trips.events.store');

        Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
        Route::post('/tracking/providers', [TrackingController::class, 'storeProvider'])->name('tracking.providers.store');
        Route::post('/tracking/devices', [TrackingController::class, 'storeDevice'])->name('tracking.devices.store');
        Route::post('/tracking/geofences', [TrackingController::class, 'storeGeofence'])->name('tracking.geofences.store');
        Route::post('/tracking/manual-ping', [TrackingController::class, 'manualPing'])->name('tracking.manual-ping.store');


        Route::get('/settlements', [SettlementController::class, 'index'])->name('settlements.index');
        Route::post('/settlements/runs', [SettlementController::class, 'createRun'])->name('settlements.runs.store');
        Route::get('/settlements/runs/{run}', [SettlementController::class, 'showRun'])->name('settlements.runs.show');
        Route::get('/settlements/statements/{statement}', [SettlementController::class, 'showStatement'])->name('settlements.statements.show');
        Route::post('/settlements/statements/{statement}/adjustments', [SettlementController::class, 'addAdjustment'])->name('settlements.statements.adjustments.store');
        Route::post('/settlements/statements/{statement}/approve', [SettlementController::class, 'approve'])->name('settlements.statements.approve');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
