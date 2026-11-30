<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ViaturaController;


Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/viaturas', [ViaturaController::class, 'index'])->name('viaturas.index');
Route::get('/viaturas/{viatura}', [ViaturaController::class, 'show'])
    ->whereNumber('viatura')
    ->name('viaturas.show');

Route::get('/marcas', [MarcaController::class, 'index'])->name('marcas.index');
Route::get('/marcas/{marca:slug}', [MarcaController::class, 'show'])->name('marcas.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});