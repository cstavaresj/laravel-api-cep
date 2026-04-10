<?php

use App\Http\Controllers\CepController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', [CepController::class, 'index'])->name('home');

// API endpoints (AJAX)
Route::post('/api/buscar-cep', [CepController::class, 'buscarPorCep'])->name('api.buscar-cep');
Route::post('/api/buscar-endereco', [CepController::class, 'buscarPorEndereco'])->name('api.buscar-endereco');
Route::post('/api/geocode', [CepController::class, 'geocode'])->name('api.geocode');
Route::post('/api/reverse-geocode', [CepController::class, 'reverseGeocode'])->name('api.reverse-geocode');
