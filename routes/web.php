<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\DistritoController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MapaController;
use App\Http\Controllers\ModeracionController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', [MapaController::class, 'inicio'])->name('inicio');
Route::get('/mapa', [MapaController::class, 'mapa'])->name('mapa');
Route::get('/mapa/datos', [MapaController::class, 'datosMapa'])
    ->middleware('throttle:60,1')
    ->name('mapa.datos');
Route::get('/estadisticas', [MapaController::class, 'estadisticas'])->name('estadisticas');
Route::view('/como-denunciar', 'paginas.denunciar')->name('denunciar');
Route::view('/privacidad', 'paginas.privacidad')->name('privacidad');

/*
|--------------------------------------------------------------------------
| Autenticación (solo visitantes). Máximo 5 intentos por minuto.
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registro'])->middleware('throttle:5,1');
});

/*
|--------------------------------------------------------------------------
| Usuarios autenticados
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // CRUD de reportes del ciudadano.
    Route::resource('reportes', ReporteController::class)
        ->parameters(['reportes' => 'reporte']);

    // Moderación: moderadores y administradores.
    Route::middleware('rol:moderador,admin')
        ->prefix('moderacion')
        ->name('moderacion.')
        ->group(function () {
            Route::get('/', [ModeracionController::class, 'index'])->name('index');
            Route::get('/{reporte}', [ModeracionController::class, 'show'])->name('show');
            Route::patch('/{reporte}', [ModeracionController::class, 'actualizar'])->name('actualizar');
        });

    // Administración: solo administradores.
    Route::middleware('rol:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('categorias', CategoriaController::class)
                ->parameters(['categorias' => 'categoria'])
                ->except('show');
            Route::resource('distritos', DistritoController::class)
                ->parameters(['distritos' => 'distrito'])
                ->except('show');
            Route::get('usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
            Route::patch('usuarios/{usuario}/rol', [UsuarioController::class, 'actualizarRol'])->name('usuarios.rol');
        });
});
