<?php

use App\Http\Controllers\EncomiendaPdfController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManfiestoPdfController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/encomiendas/{encomienda}/pdf', [EncomiendaPdfController::class, 'show'])->name('encomienda.pdf');
Route::get('/manifiestos/{manifiesto}/pdf', [ManfiestoPdfController::class, 'show'])->name('manifiesto.pdf');
Route::get('/encomiendas/{encomienda}/comprobante', [EncomiendaPdfController::class, 'comprobante'])->name('encomienda.comprobante');
Route::get('/manifiestos/{manifiesto}/control', [ManfiestoPdfController::class, 'control'])->name('manifiesto.control');
