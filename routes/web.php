<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnticipoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\TeletrabajoController;
use App\Http\Controllers\VacacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/permisos/crear', [PermisoController::class, 'create'])->name('permisos.create');
Route::post('/permisos', [PermisoController::class, 'store'])->name('permisos.store');

Route::get('/anticipos/crear', [AnticipoController::class, 'create'])->name('anticipos.create');
Route::post('/anticipos', [AnticipoController::class, 'store'])->name('anticipos.store');

Route::get('/teletrabajos/crear', [TeletrabajoController::class, 'create'])->name('teletrabajos.create');
Route::post('/teletrabajos', [TeletrabajoController::class, 'store'])->name('teletrabajos.store');

Route::get('/medicamentos/crear', [MedicamentoController::class, 'create'])->name('medicamentos.create');
Route::post('/medicamentos', [MedicamentoController::class, 'store'])->name('medicamentos.store');

Route::get('/vacaciones/crear', [VacacionController::class, 'create'])->name('vacaciones.create');
Route::post('/vacaciones', [VacacionController::class, 'store'])->name('vacaciones.store');

Route::get('/prestamos/crear', [PrestamoController::class, 'create'])->name('prestamos.create');
Route::post('/prestamos', [PrestamoController::class, 'store'])->name('prestamos.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/panel', [AdminController::class, 'index'])->name('panel');
    Route::get('/admin/usuarios/crear', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/usuarios', [AdminController::class, 'storeUser'])->name('admin.users.store');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
