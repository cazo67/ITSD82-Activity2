<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

/**
 * Public auth pages
 */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

/**
 * Everything below requires login
 */
Route::middleware('auth')->group(function () {

    // logout (use controller version OR closure version — pick ONE)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Tasks CRUD
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::patch('/tasks/{task}', [TaskController::class, 'update']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'update']);
});

/**
 * Admin-only user management
 */
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);
});

/**
 * Optional: default landing
 */
Route::get('/', function () {
    return redirect('/login');
});
