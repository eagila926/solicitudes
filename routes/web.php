<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnticipoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\TeletrabajoController;
use App\Http\Controllers\VacacionController;
use App\Http\Controllers\AsistenciaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AprobacionController;
use App\Http\Controllers\HoraExtraController;
/*
|--------------------------------------------------------------------------
| Página principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Solicitudes de permisos
|--------------------------------------------------------------------------
*/

Route::get('/permisos/crear', [PermisoController::class, 'create'])
    ->name('permisos.create');

Route::post('/permisos', [PermisoController::class, 'store'])
    ->name('permisos.store');

/*
|--------------------------------------------------------------------------
| Solicitud de horas extra
|--------------------------------------------------------------------------
*/

Route::get('/horasextras/crear', [HoraExtraController::class, 'create'])
    ->name('horasextras.create');

Route::post('/horasextras', [HoraExtraController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('horasextras.store');

    

    /*
|--------------------------------------------------------------------------
| Solicitudes de anticipos
|--------------------------------------------------------------------------
*/

Route::get('/anticipos/crear', [AnticipoController::class, 'create'])
    ->name('anticipos.create');

Route::post('/anticipos', [AnticipoController::class, 'store'])
    ->name('anticipos.store');

/*
|--------------------------------------------------------------------------
| Solicitudes de teletrabajo
|--------------------------------------------------------------------------
*/

Route::get('/teletrabajos/crear', [TeletrabajoController::class, 'create'])
    ->name('teletrabajos.create');

Route::post('/teletrabajos', [TeletrabajoController::class, 'store'])
    ->name('teletrabajos.store');

/*
|--------------------------------------------------------------------------
| Solicitudes de medicamentos
|--------------------------------------------------------------------------
*/

Route::get('/medicamentos/crear', [MedicamentoController::class, 'create'])
    ->name('medicamentos.create');

Route::post('/medicamentos', [MedicamentoController::class, 'store'])
    ->name('medicamentos.store');

/*
|--------------------------------------------------------------------------
| Solicitudes de vacaciones
|--------------------------------------------------------------------------
*/

Route::get('/vacaciones/crear', [VacacionController::class, 'create'])
    ->name('vacaciones.create');

Route::post('/vacaciones', [VacacionController::class, 'store'])
    ->name('vacaciones.store');

/*
|--------------------------------------------------------------------------
| Solicitudes de préstamos
|--------------------------------------------------------------------------
*/

Route::get('/prestamos/crear', [PrestamoController::class, 'create'])
    ->name('prestamos.create');

Route::post('/prestamos', [PrestamoController::class, 'store'])
    ->name('prestamos.store');

/*
|--------------------------------------------------------------------------
| Registro de asistencia
|--------------------------------------------------------------------------
*/

Route::get('/asistencias/crear', [AsistenciaController::class, 'create'])
    ->name('asistencias.create');

Route::post('/asistencias', [AsistenciaController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('asistencias.store');

/*
|--------------------------------------------------------------------------
| Autenticación - Usuarios invitados
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');

});

/*
|--------------------------------------------------------------------------
| Panel administrativo - Usuarios autenticados
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function () {

    Route::get('/panel', [AdminController::class, 'index'])
        ->name('panel');

    /*
    |--------------------------------------------------------------------------
    | Gestión de usuarios
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/usuarios/crear', [AdminController::class, 'createUser'])
        ->name('admin.users.create');

    Route::post('/admin/usuarios', [AdminController::class, 'storeUser'])
        ->name('admin.users.store');

    /*
    |--------------------------------------------------------------------------
    | Gestión de aprobaciones
    |--------------------------------------------------------------------------
    */

    Route::prefix('aprobaciones')
        ->name('aprobaciones.')
        ->group(function () {

            Route::get(
                '/{solicitud}',
                [AprobacionController::class, 'show']
            )->name('show');

            Route::post(
                '/{solicitud}/aprobar',
                [AprobacionController::class, 'aprobar']
            )->name('aprobar');

            Route::post(
                '/{solicitud}/rechazar',
                [AprobacionController::class, 'rechazar']
            )->name('rechazar');

        });

    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

});

