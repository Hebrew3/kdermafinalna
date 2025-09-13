<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Auth\RoleBasedLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Main dashboard route - redirects based on role
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Role-based dashboard routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin'])->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.admin');
        })->name('dashboard');

        // User Management - Full CRUD Resource Routes
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::get('/users-export', [UserController::class, 'export'])->name('users.export');

        // Service Management - Full CRUD Resource Routes
        Route::resource('services', ServiceController::class);
        Route::patch('/services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])->name('services.toggle-status');
        Route::patch('/services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
        Route::get('/services-export', [ServiceController::class, 'export'])->name('services.export');

        Route::get('/appointments', function () {
            return view('admin.appointments.index');
        })->name('appointments');

        Route::get('/inventory', function () {
            return view('admin.inventory.index');
        })->name('inventory');

        Route::get('/analytics', function () {
            return view('admin.analytics.index');
        })->name('analytics');

        Route::get('/settings', function () {
            return view('admin.settings.index');
        })->name('settings');
    });

    // Staff routes
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.staff');
        })->name('dashboard');

        Route::get('/schedule', function () {
            return view('staff.schedule');
        })->name('schedule');

        Route::get('/clients', function () {
            return view('staff.clients');
        })->name('clients');

        Route::get('/services', function () {
            return view('staff.services');
        })->name('services');

        Route::get('/messages', function () {
            return view('staff.messages');
        })->name('messages');

        Route::get('/help', function () {
            return view('staff.help');
        })->name('help');
    });

    // Client routes
    Route::prefix('client')->name('client.')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.client');
        })->name('dashboard');

        Route::get('/appointments', function () {
            return view('client.appointments');
        })->name('appointments');

        Route::get('/services', function () {
            return view('client.services');
        })->name('services');

        Route::get('/payments', function () {
            return view('client.payments');
        })->name('payments');

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
        Route::patch('/profile', [ProfileController::class, 'updateClient'])->name('profile.update');

        Route::get('/messages', function () {
            return view('client.messages');
        })->name('messages');

        Route::get('/help', function () {
            return view('client.help');
        })->name('help');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
