<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Ruta principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Paneles por rol
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::view('/admin', 'panels.admin')
        ->middleware('role:admin')
        ->name('admin.panel');

    Route::view('/docente', 'panels.docente')
        ->middleware('role:admin,docente')
        ->name('docente.panel');

    Route::view('/estudiante', 'panels.estudiante')
        ->middleware('role:admin,docente,estudiante')
        ->name('estudiante.panel');
});

require __DIR__.'/auth.php';