<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrdenController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'formulario'])->name('login');
    Route::post('login', [LoginController::class, 'entrar']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', InicioController::class)->name('inicio');
    Route::post('salir', [LoginController::class, 'salir'])->name('salir');

    Route::resource('clientes', ClienteController::class)->except('show');
    Route::resource('empleados', EmpleadoController::class)->except('show');
    Route::resource('articulos', ArticuloController::class)->except('show');
    Route::resource('materiales', MaterialController::class)->except('show')->parameters(['materiales' => 'material']);
    Route::resource('servicios', ServicioController::class)->except('show');
    Route::resource('inventario', InventarioController::class)->except('show');

    Route::resource('ordenes', OrdenController::class)->only('index', 'create', 'store', 'show')->parameters(['ordenes' => 'orden']);
    Route::post('ordenes/{orden}/anular', [OrdenController::class, 'anular'])->name('ordenes.anular');

    Route::resource('usuarios', UsuarioController::class)->except('show')->middleware('can:administrar');
});
