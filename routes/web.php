<?php
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin-only routes
});
// Admin dan user
Route::middleware(['auth', 'role:admin,user'])->group(function () {
    // Routes accessible to both admin and user
});
require __DIR__ . '/settings.php';