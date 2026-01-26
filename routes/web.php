<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;


Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
Route::get('/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
Route::get('/clientes/{cliente}', [ClienteController::class, 'show'])->name('clientes.show');
Route::get('/clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

Route::get('/producto', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/producto/create', [ProductoController::class, 'create'])->name('productos.create');
Route::post('/producto', [ProductoController::class, 'store'])->name('productos.store');
Route::get('/producto/{producto}', [ProductoController::class, 'show'])->name('productos.show');
Route::get('/producto/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
Route::put('/producto/{producto}', [ProductoController::class, 'update'])->name('productos.update');
Route::delete('/producto/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
