<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('productos.index');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'mostrarLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'ingresar'])
        ->middleware('throttle:5,1')
        ->name('login.ingresar');

    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])
        ->name('registro');

    Route::post('/registro', [AuthController::class, 'registrar'])
        ->name('registro.guardar');
});

Route::middleware('auth')->group(function () {

    Route::resource('productos', ProductoController::class)
        ->parameters(['productos' => 'producto'])
        ->except(['show']);

    Route::post('/logout', [AuthController::class, 'salir'])
        ->name('logout');
});
