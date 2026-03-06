<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

// Redireciona raiz para produtos ou login
Route::get('/', fn () => redirect()->route('produtos.index'));

// Autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Rotas protegidas
Route::middleware('auth')->group(function () {
    Route::resource('produtos', ProdutoController::class)->except(['show']);
    Route::resource('categorias', CategoriaController::class)->except(['show']);
});
