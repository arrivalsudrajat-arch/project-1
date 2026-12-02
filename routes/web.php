<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEmployeeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KaryawanDashboardController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === User::ROLE_ADMIN
            ? redirect()->route('admin.dashboard')
            : redirect()->route('karyawan.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::view('/mockup', 'mockup.index')->name('mockup');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return Auth::user()->role === User::ROLE_ADMIN
            ? redirect()->route('admin.dashboard')
            : redirect()->route('karyawan.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
            Route::post('/schedules/generate', [AdminDashboardController::class, 'generateYear'])->name('admin.schedules.generate');
            Route::get('/employees/{user}/schedule', [AdminDashboardController::class, 'showEmployeeSchedule'])->name('admin.employees.schedule');
            Route::patch('/employees/{user}/start-date', [AdminDashboardController::class, 'updateEmployeeStartDate'])->name('admin.employees.start-date');
            Route::patch('/employees/{user}/schedule-day', [AdminDashboardController::class, 'updateScheduleDay'])->name('admin.employees.schedule-day');

            Route::get('/employees', [AdminEmployeeController::class, 'index'])->name('admin.employees.index');
            Route::get('/employees/create', [AdminEmployeeController::class, 'create'])->name('admin.employees.create');
            Route::post('/employees', [AdminEmployeeController::class, 'store'])->name('admin.employees.store');
            Route::get('/employees/{user}/edit', [AdminEmployeeController::class, 'edit'])->name('admin.employees.edit');
            Route::put('/employees/{user}', [AdminEmployeeController::class, 'update'])->name('admin.employees.update');
            Route::patch('/employees/{user}/toggle-status', [AdminEmployeeController::class, 'toggleStatus'])->name('admin.employees.toggle-status');
            Route::delete('/employees/{user}', [AdminEmployeeController::class, 'destroy'])->name('admin.employees.destroy');
        });

    Route::middleware('role:karyawan,admin')
        ->prefix('karyawan')
        ->group(function () {
            Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])->name('karyawan.dashboard');
        });
});
