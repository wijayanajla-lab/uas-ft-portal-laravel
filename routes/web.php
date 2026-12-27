<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\LabScheduleController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'index'])->name('portal.index');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [LabScheduleController::class, 'dashboard'])->name('dashboard');
        Route::post('/schedules', [LabScheduleController::class, 'store'])->name('schedules.store');
        Route::put('/schedules/{schedule}', [LabScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [LabScheduleController::class, 'destroy'])->name('schedules.destroy');
    });
});