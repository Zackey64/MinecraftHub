<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\WorldController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::view('/', 'dashboard.index')->name('dashboard.index');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/worlds', [WorldController::class, 'index'])->name('worlds.index');
    Route::get('/worlds/create', [WorldController::class, 'create'])->name('worlds.create');
    Route::post('/worlds', [WorldController::class, 'store'])->name('worlds.store');
    Route::get('/worlds/{world}', [WorldController::class, 'show'])->name('worlds.show');
    Route::get('/worlds/{world}/edit', [WorldController::class, 'edit'])->name('worlds.edit');
    Route::put('/worlds/{world}', [WorldController::class, 'update'])->name('worlds.update');
    Route::delete('/worlds/{world}', [WorldController::class, 'destroy'])->name('worlds.destroy');
});
