<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\AuthController;
// Guest only routes (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes (Todos & Logout)
Route::middleware('auth')->group(function () {
    // Home Page (Todo List)
    Route::get('/', [TodoController::class, 'index'])->name('todos.index');

    // Create Todo Page
    Route::get('/create', [TodoController::class, 'create'])->name('todos.create');

    // Save Todo
    Route::post('/store', [TodoController::class, 'store'])->name('todos.store');

    // Edit Todo Page
    Route::get('/edit/{id}', [TodoController::class, 'edit'])->name('todos.edit');

    // Update Todo
    Route::put('/update/{id}', [TodoController::class, 'update'])->name('todos.update');

    // Delete Todo
    Route::delete('/delete/{id}', [TodoController::class, 'destroy'])->name('todos.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});