<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProduccionController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;

// Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Módulo Inventario (Admin e Inventario)
    Route::middleware(['role:Administrador,Inventario'])->group(function () {
        Route::resource('productos', ProductoController::class);
        Route::resource('inventarios', InventarioController::class);
    });

    // Módulo Producción (Admin y Producción)
    Route::middleware(['role:Administrador,Producción'])->group(function () {
        Route::resource('produccion', ProduccionController::class);
    });

    // Módulo Ventas (Admin y Ventas)
    Route::middleware(['role:Administrador,Ventas'])->group(function () {
        Route::resource('ventas', VentaController::class);
        Route::resource('clientes', ClienteController::class);
    });

    // Módulo Configuración (Solo Admin)
    Route::middleware(['role:Administrador'])->group(function () {
        Route::resource('usuarios', UserController::class);
        Route::resource('roles', RoleController::class);
    });
});
