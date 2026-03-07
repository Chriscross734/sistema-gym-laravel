<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalizadorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EntrenadorController;
use App\Http\Controllers\DashboardController; // Agregado
use App\Http\Controllers\Admin\AtletaController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (Sin Login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome'); 
});

Route::get('/analizador', [AnalizadorController::class, 'index'])->name('analizador.index');
Route::post('/analizador', [AnalizadorController::class, 'analizar'])->name('analizador.analizar');
Route::get('/nosotros', function () { return view('sobreNosotros.sobre'); });
Route::get('/tienda', function () { return view('Tienda.Tindex'); });
Route::get('/precios', function () { return view('Pricing.precios'); });
Route::get('/rutinas', function () { return view('Rutinas.rutinasVista'); });

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Requieren Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // --- Vistas del Atleta (Usuario Logueado Común) ---
    Route::get('/dashboard', function () { return view('loggiado.dashboard'); })->name('dashboard');
    Route::get('/Entrenamientos', function () { return view('loggiado.entrenamientos'); })->name('entrenamientos');
    Route::get('/dieta', function () { return view('loggiado.dieta'); })->name('dieta');
    Route::get('/horario', function () { return view('loggiado.horario'); })->name('horario');
    Route::get('/tiendalog', function () { return view('loggiado.tiendaloggiado'); })->name('tiendalog');

    /*
    |----------------------------------------------------------------------
    | Rutas de Administración (Solo Administradores con prefijo /admin)
    |----------------------------------------------------------------------
    */
    Route::prefix('admin')->middleware(['can:admin-access'])->group(function () {
        
        // Dashboard Principal (Cargado desde el Controlador para evitar errores de variables)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Gestión de Atletas (CRUD Completo)
        Route::get('/atletas', [AtletaController::class, 'index'])->name('admin.atletas');
        Route::post('/atletas', [AtletaController::class, 'store'])->name('admin.atletas.store');
        Route::put('/atletas/{id}', [AtletaController::class, 'update'])->name('admin.atletas.update');
        Route::delete('/atletas/{id}', [AtletaController::class, 'destroy'])->name('admin.atletas.destroy');
        Route::get('/atletas/{id}', [AtletaController::class, 'show'])->name('admin.atletas.show');
        Route::post('/atletas/{id}/stats', [AtletaController::class, 'storeStat'])->name('admin.atletas.stats.store');

        // Otras secciones administrativas
        Route::get('/suscripciones', function () { return view('admin.subscripciones.index'); })->name('admin.suscripciones');
        Route::get('/equipamiento', function () { return view('admin.equipamiento.index'); })->name('admin.equipamiento');
        Route::get('/reportes', function () { return view('admin.reportes.index'); })->name('admin.reportes');

        // Gestión de Clientes (Legacy / Otros roles)
        Route::resource('clientes', ClienteController::class)->names('clientes');
        Route::get('/clientes-pdf', [ClienteController::class, 'generarPDF'])->name('clientes.pdf');

        // Gestión de Entrenadores
        Route::resource('entrenadores', EntrenadorController::class)->names('entrenadores');
        Route::get('/entrenadores-pdf', [EntrenadorController::class, 'generarPDF'])->name('entrenadores.pdf');
    });
});

// Scaffolding de Autenticación (Breeze/Jetstream)
require __DIR__.'/auth.php';