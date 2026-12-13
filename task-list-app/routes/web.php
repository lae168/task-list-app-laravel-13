<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tasks');

// Display all tasks
Route::get('/tasks', [TaskController::class, 'index'])
    ->name('tasks.index');

// Show create task form
Route::get('/tasks/create', [TaskController::class, 'create'])
    ->name('tasks.create');

// Store new task
Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');

// Show edit task form
Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
    ->name('tasks.edit');

// Update existing task
Route::put('/tasks/{task}', [TaskController::class, 'update'])
    ->name('tasks.update');

// Delete task
Route::delete('/tasks/{task}', [TaskController::class, 'delete'])
    ->name('tasks.delete');

// Show task details
Route::get('/tasks/{task}', [TaskController::class, 'show'])
    ->name('tasks.show');

// Route::resource('tasks', TaskController::class);
