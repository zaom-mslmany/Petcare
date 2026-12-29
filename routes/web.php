<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

Route::get('/booking', [AppointmentController::class, 'create'])->name('booking.create');

Route::post('/booking', [AppointmentController::class, 'store'])->name('booking.store');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {

        Route::get('/dashboard', [AuthController::class, 'dashboard'])
            ->name('dashboard');

        // Appointments
        Route::get('/appointments', [AdminAppointmentController::class, 'index'])
            ->name('appointments.index');

        Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])
            ->name('appointments.show');

        Route::patch('/appointments/{appointment}/status', [AdminAppointmentController::class, 'updateStatus'])
            ->name('appointments.updateStatus');

        // Services
        Route::resource('/services', AdminServiceController::class)
            ->names('services');
    });

});