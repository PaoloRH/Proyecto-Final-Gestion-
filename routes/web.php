<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Estudiantes\EstudiantesController;
use App\Http\Controllers\Notas\NotasController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ReportePdfController;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();

        return $user->role === 'profesor'
            ? redirect()->route('estudiantes.index')
            : redirect()->route('estudiantes.create');
    }

    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Rutas protegidas (solo autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/welcome', [WelcomeController::class, 'index'])->name('welcome');

    /*
    |--------------------------------------------------------------------------
    | Estudiantes
    |--------------------------------------------------------------------------
    */
    Route::prefix('estudiantes')->name('estudiantes.')->group(function () {
        Route::get('/', [EstudiantesController::class, 'index'])->name('index');
        Route::get('/create', [EstudiantesController::class, 'create'])->name('create');
        Route::post('/', [EstudiantesController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [EstudiantesController::class, 'edit'])->name('edit');
        Route::put('/{estudiante}', [EstudiantesController::class, 'update'])->name('update');
        Route::get('/delete/{id}', [EstudiantesController::class, 'delete'])->name('delete');
        Route::delete('/{estudiante}', [EstudiantesController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Notas — simulación
    |--------------------------------------------------------------------------
    */

    // 🔹 Listado histórico de simulaciones (últimas 10)
    Route::get('/notas/index', [NotasController::class, 'index'])->name('notas.index');

    // 🔹 Simulación general (sin estudiante)
    Route::get('/notas/simulacion', [NotasController::class, 'simulacion'])
        ->name('notas.simulacion');

    // 🔹 Procesar cálculo general
    // 🔥 AHORA usa el mismo controlador que el cálculo individual
    Route::post('/notas/simulacion', [NotasController::class, 'calcularSimulacion'])
        ->name('notas.simulacion.calcular');

    // 🔹 Simulación para un estudiante específico
    Route::get('/notas/simulacion/{estudianteId}', [NotasController::class, 'mostrarSimulacion'])
        ->name('notas.simulacion.individual');

    // 🔹 Procesar cálculo individual
    // 🔥 Sigue usando el mismo método calcularSimulacion
    Route::post('/notas/simulacion/{estudianteId}', [NotasController::class, 'calcularSimulacion'])
        ->name('notas.simulacion.calcular.individual');

    // 🔹 Historial de simulaciones por estudiante
    Route::get('/notas/simulaciones/{estudianteId}', [NotasController::class, 'obtenerSimulacionesPorEstudiante'])
        ->name('notas.simulaciones.estudiante');

    /*
    |--------------------------------------------------------------------------
    | Reportes PDF
    |--------------------------------------------------------------------------
    */
    Route::get('/pdf/estudiantes', [ReportePdfController::class, 'estudiantes'])
        ->name('pdf.estudiantes');

    Route::get('/pdf/estudiante/{id}', [ReportePdfController::class, 'estudiante'])
        ->name('pdf.estudiante');
});

/*
|--------------------------------------------------------------------------
| Login y logout
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Carga del sistema de autenticación predeterminado
require __DIR__ . '/auth.php';
