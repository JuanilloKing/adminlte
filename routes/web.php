<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;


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
Route::delete('/producto/{producto}/pdf', [ProductoController::class, 'destroyPdf'])->name('productos.pdf.destroy');
Route::delete('/producto/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

Route::get('/empleado', [EmpleadoController::class, 'index'])->name('empleados.index');
Route::get('/empleado/create', [EmpleadoController::class, 'create'])->name('empleados.create');
Route::post('/empleado', [EmpleadoController::class, 'store'])->name('empleados.store');
Route::get('/empleado/{empleado}', [EmpleadoController::class, 'show'])->name('empleados.show');
Route::get('/empleado/{empleado}/edit', [EmpleadoController::class, 'edit'])->name('empleados.edit');
Route::put('/empleado/{empleado}', [EmpleadoController::class, 'update'])->name('empleados.update');
Route::delete('/empleado/{empleado}', [EmpleadoController::class, 'destroy'])->name('empleados.destroy');

Route::get('/pedido', [PedidoController::class, 'index'])->name('pedidos.index');
Route::get('/pedido/create', [PedidoController::class, 'create'])->name('pedidos.create');
Route::post('/pedido', [PedidoController::class, 'store'])->name('pedidos.store');
Route::get('/pedido/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
Route::get('/pedido/{pedido}/edit', [PedidoController::class, 'edit'])->name('pedidos.edit');
Route::put('/pedido/{pedido}', [PedidoController::class, 'update'])->name('pedidos.update');
Route::delete('/pedido/{pedido}', [PedidoController::class, 'destroy'])->name('pedidos.destroy');

Route::get('/ticket', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/ticket/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/ticket', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/ticket/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
Route::get('/ticket/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
Route::put('/ticket/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
Route::delete('/ticket/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');

// Profile Routes
Route::get('/admin/settings', [ProfileController::class, 'settings'])->name('profile.settings');
Route::put('/admin/settings/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
Route::put('/admin/settings/password', [ProfileController::class, 'updatePassword'])->name('password.update');