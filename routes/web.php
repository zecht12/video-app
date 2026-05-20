<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VideoRequestController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserController::class, 'login']);
    Route::get('/register', [UserController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [UserController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');

    Route::middleware('role:customer')->group(function () {
        Route::post('/video-requests', [VideoRequestController::class, 'store'])->name('video-requests.store');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/customers', [UserController::class, 'index'])->name('customers.index');
        Route::post('/customers', [UserController::class, 'store'])->name('customers.store');
        Route::put('/customers/{user}', [UserController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{user}', [UserController::class, 'destroy'])->name('customers.destroy');

        Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');
        Route::put('/videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::delete('/videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/requests', [VideoRequestController::class, 'index'])->name('requests.index');
        Route::put('/requests/{id}/approve', [VideoRequestController::class, 'approve'])->name('requests.approve');
        Route::put('/requests/{id}/reject', [VideoRequestController::class, 'reject'])->name('requests.reject');
    });
});
