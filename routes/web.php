<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
});

Route::get('/tasker', [TaskController::class, 'index'])->name('tasker');

Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/', [TaskController::class, 'store'])->name('tasks.store');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});
