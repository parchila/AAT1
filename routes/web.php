<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MensajeContactoController;

Route::get('/', function () {
    return view('inicio');
});

// Rutas de recursos
Route::resource('productos', ProductoController::class);
Route::resource('clientes', ClienteController::class);
Route::resource('contacto', MensajeContactoController::class)->only(['create', 'store', 'index']);


Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
Route::get('/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');