<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Sesión 07: quien no ha iniciado sesión solo ve el login
Route::middleware('guest')->group(function () {
    Route::livewire('/login', 'pages::auth.login')
        ->name('login');
});

// Sesión 07: todas las rutas del panel van dentro del grupo auth
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/productos');

    Route::livewire('/productos', 'pages::productos.listados')
        ->name('productos.index');

    // Sesión 05: registrar entradas y salidas + kardex
    Route::livewire('/movimientos/registrar', 'pages::movimientos.registrar')
        ->name('movimientos.registrar');

    // Salir bien son 3 cosas: logout, invalidate y regenerateToken
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
