<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;



Route::get('/', function () {
    return view('welcome');
});

// All pages below need a logged-in, active user
Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Temporary page: replaced by the real tasks list in a later step
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');

    // Admin only
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/users', function () {
            return 'Admin: users (temporary)';
        })->name('admin.users');

        Route::get('/companies', function () {
            return 'Admin: companies (temporary)';
        })->name('admin.companies');
    });
});

require __DIR__.'/auth.php';