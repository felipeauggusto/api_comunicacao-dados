<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdutoController;
use App\Http\Middleware\VerificarSessao;
use Illuminate\Support\Facades\Route;

// Redireciona raiz para login
Route::get('/', fn() => redirect()->route('login'));

// Rotas públicas de autenticação
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')
    ->middleware('throttle:5,1'); // Limitação extra de tentativas via middleware HTTP
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas protegidas — exigem sessão válida
Route::middleware(VerificarSessao::class)->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::resource('produtos', ProdutoController::class);
});
