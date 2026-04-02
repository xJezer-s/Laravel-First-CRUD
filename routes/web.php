<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/**
 * Route:get    | Consultar
 * Route:post   | Guardar
 * Route:put    | Actualizar
 * Route:delete | Eliminar
 */

/**
*Route::get('/', [PageController::class, 'home'])->name('home');
*Route::get('/tasker', [PageController::class, 'tasker'])->name('tasker');
*/

Route::controller(PageController::class)->group(function () {
    Route::get('/',       'home')->name('home');
    Route::get('/tasker', 'tasker')->name('tasker');
});