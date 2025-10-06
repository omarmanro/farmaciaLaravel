<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\PedidoController;

Route::get('/', function () {
    return redirect()->route('pedidos.create');
})->name('home');

Route::get('/medicamentos/buscar', [MedicamentoController::class, 'buscar'])->name('medicamentos.buscar');
Route::post('/medicamentos/verificar-disponibilidad', [MedicamentoController::class, 'verificarDisponibilidad'])->name('medicamentos.verificar-disponibilidad');
Route::get('/pedidos/create', [PedidoController::class, 'create'])->name('pedidos.create');
Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
Route::get('/pedidos/{id}', [PedidoController::class, 'show'])->name('pedidos.show');
