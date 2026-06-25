<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminRideController;
use App\Http\Controllers\Auth\DriverAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\Driver\RideController;

use App\Http\Controllers\Auth\LogoutController;

// ... your other routes ...

// Universal logout route used by the admin/driver sidebars
Route::post('/site-logout', [LogoutController::class, 'logout'])->name('site.logout');


// Landing page (auth tabs)
Route::get('/', function () {
    return view('auth.landing');
})->name('landing');

// Driver auth
Route::get('/driver/register', [DriverAuthController::class, 'showRegisterForm'])->name('driver.register');
Route::post('/driver/register', [DriverAuthController::class, 'register']);
Route::get('/driver/login', [DriverAuthController::class, 'showLoginForm'])->name('driver.login');
Route::post('/driver/login', [DriverAuthController::class, 'login']);
Route::post('/driver/logout', [DriverAuthController::class, 'logout'])->name('driver.logout');

// Admin auth
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin dashboard
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// Driver dashboard
Route::middleware(['auth:driver'])->group(function () {
    Route::get('/driver/dashboard', function () {
        return view('driver.dashboard');
    })->name('driver.dashboard');
});



Route::middleware(['auth:driver'])->prefix('driver')->as('driver.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('driver.dashboard');
    })->name('dashboard');

    // Rides (only add rides, for now)
    Route::get('/rides/create', [RideController::class, 'create'])->name('rides.create');
    Route::post('/rides', [RideController::class, 'store'])->name('rides.store');
});



// Admin dashboard + management
Route::middleware(['auth:admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Manage Drivers
    Route::get('/admin/drivers/pending', [App\Http\Controllers\Admin\DriverController::class, 'pending'])->name('admin.drivers.pending');
    Route::post('/admin/drivers/{driver}/accept', [App\Http\Controllers\Admin\DriverController::class, 'accept'])->name('admin.drivers.accept');
    Route::post('/admin/drivers/{driver}/reject', [App\Http\Controllers\Admin\DriverController::class, 'reject'])->name('admin.drivers.reject');

    Route::prefix('admin')->group(function () {
    Route::get('/rates', [RateController::class, 'index'])->name('admin.rates.index');
    Route::get('/rates/create', [RateController::class, 'create'])->name('admin.rates.create');
    Route::post('/rates', [RateController::class, 'store'])->name('admin.rates.store');
    Route::get('/rates/{rate}/edit', [RateController::class, 'edit'])->name('admin.rates.edit');
    Route::put('/rates/{rate}', [RateController::class, 'update'])->name('admin.rates.update');
    Route::delete('/rates/{rate}', [RateController::class, 'destroy'])->name('admin.rates.destroy');
});
});



// Admin Rides Management
Route::prefix('admin/rides')->group(function () {
    Route::get('/', [AdminRideController::class, 'index'])->name('admin.rides.index'); // All rides
    Route::get('/today', [AdminRideController::class, 'today'])->name('admin.rides.today'); // Today’s rides
    Route::get('/{ride}/edit', [AdminRideController::class, 'edit'])->name('admin.rides.edit');
    Route::put('/{ride}', [AdminRideController::class, 'update'])->name('admin.rides.update');
    Route::delete('/{ride}', [AdminRideController::class, 'destroy'])->name('admin.rides.destroy');
});

use App\Http\Controllers\Admin\InvoiceController;

Route::prefix('admin')->middleware('auth:admin')->group(function () {

    // Invoices
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('admin.invoices.index');
    Route::post('/invoices/generate/{driver}', [InvoiceController::class, 'generate'])->name('admin.invoices.generate');

});






require __DIR__.'/auth.php';
