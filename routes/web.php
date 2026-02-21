<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Manager\InventoryController;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    // Manager Routes
    Route::get('/dashboard/manager', [DashboardController::class, 'manager'])
        ->name('dashboard.manager');

    // Cashier Routes
    Route::get('/dashboard/cashier', [DashboardController::class, 'cashier'])
        ->name('dashboard.cashier');

    // Barista Routes
    Route::get('/dashboard/barista', [DashboardController::class, 'barista'])
        ->name('dashboard.barista');

    // Inventory Routes (Manager)
    Route::prefix('manager')->name('manager.')->group(function () {
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

        // Staff Management
        Route::get('/staff', [UserController::class, 'index'])->name('staff.index');
        Route::get('/staff/create', [UserController::class, 'create'])->name('staff.create');
        Route::post('/staff', [UserController::class, 'store'])->name('staff.store');
        Route::get('/staff/{user}/edit', [UserController::class, 'edit'])->name('staff.edit');
        Route::put('/staff/{user}', [UserController::class, 'update'])->name('staff.update');
        Route::post('/staff/{user}/deactivate', [UserController::class, 'deactivate'])->name('staff.deactivate');
        Route::post('/staff/{user}/reactivate', [UserController::class, 'reactivate'])->name('staff.reactivate');
        Route::delete('/staff/{user}', [UserController::class, 'destroy'])->name('staff.destroy');

        Route::get('/promotions', function () {
            return view('manager.promotions.index');
        })->name('promotions.index');

        Route::get('/feedback', function () {
            return view('manager.feedback.index');
        })->name('feedback.index');

        Route::get('/reports', function () {
            return view('manager.reports.index');
        })->name('reports.index');
    });

    // Admin/Staff Users Management (backward compatibility)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
