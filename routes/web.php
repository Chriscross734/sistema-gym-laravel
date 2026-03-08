<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AnalizadorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EntrenadorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AtletaController;
use App\Http\Controllers\Admin\SubscribicionesController;
use App\Http\Controllers\DietaController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| 1. RUTAS PÚBLICAS
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome'); 
});

Route::get('/precios', function () {
    $planes = DB::table('plans')->pluck('precio', 'slug');
    return view('Pricing.precios', compact('planes'));
})->name('public.precios');

Route::get('/analizador', [AnalizadorController::class, 'index'])->name('analizador.index');
Route::post('/analizador', [AnalizadorController::class, 'analizar'])->name('analizador.analizar');
Route::get('/nosotros', function () { return view('sobreNosotros.sobre'); });
Route::get('/tienda', function () { return view('Tienda.Tindex'); });
Route::get('/rutinas', function () { return view('Rutinas.rutinasVista'); });

/*
|--------------------------------------------------------------------------
| 2. RUTAS PROTEGIDAS (Requieren Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // --- Panel del Atleta (Dashboard Principal) ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // --- Sección de Nutrición Inteligente ---
    Route::get('/dieta', [DietaController::class, 'index'])->name('dieta');
    Route::post('/dieta/comida', [DietaController::class, 'store'])->name('comida.store');
    Route::patch('/comida/{id}/completar', [DietaController::class, 'completarComida'])->name('comida.completar');
    Route::delete('/comida/{id}', [DietaController::class, 'destroy'])->name('comida.destroy');
    Route::delete('/comida/{id}', [DietaController::class, 'destroy'])->name('comida.destroy');

    // --- Otras Secciones del Atleta ---
    Route::get('/entrenamientos', function () { return view('loggiado.entrenamientos'); })->name('entrenamientos');
    Route::get('/horario', function () { return view('loggiado.horario'); })->name('horario');
    Route::get('/tiendalog', function () { return view('loggiado.tiendaloggiado'); })->name('tiendalog');

    // --- Carnet Digital ---
    Route::get('/mi-carnet', [AtletaController::class, 'miCarnet'])->name('atleta.carnet');
    Route::post('/dieta/metas', [DietaController::class, 'actualizarMetas'])->name('metas.update');

    Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   Route::post('/atleta/hidratacion', [DashboardController::class, 'actualizarHidratacion'])->name('atleta.hidratacion');
});

    /*
    |--------------------------------------------------------------------------
    | 3. RUTAS DE ADMINISTRACIÓN (Solo usuarios con permiso 'admin-access')
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->middleware(['can:admin-access'])->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // CRUD Atletas
        Route::get('/atletas', [AtletaController::class, 'index'])->name('admin.atletas');
        Route::post('/atletas', [AtletaController::class, 'store'])->name('admin.atletas.store');
        Route::put('/atletas/{id}', [AtletaController::class, 'update'])->name('admin.atletas.update');
        Route::delete('/atletas/{id}', [AtletaController::class, 'destroy'])->name('admin.atletas.destroy');
        Route::get('/atletas/{id}', [AtletaController::class, 'show'])->name('admin.atletas.show');
        Route::post('/atletas/{id}/stats', [AtletaController::class, 'storeStat'])->name('admin.atletas.stats.store');

        // Suscripciones y Precios
        Route::get('/suscripciones', [SubscribicionesController::class, 'index'])->name('admin.subscriptions.index');
        Route::get('/suscripciones/reporte', [SubscribicionesController::class, 'report'])->name('admin.subscriptions.report');
        Route::post('/suscripciones/update-price', [SubscribicionesController::class, 'updatePrice'])->name('admin.subscriptions.updatePrice');

        // Secciones estáticas
        Route::get('/equipamiento', function () { return view('admin.equipamiento.index'); })->name('admin.equipamiento');
        Route::get('/reportes', function () { return view('admin.reportes.index'); })->name('admin.reportes');

        // Otros Recursos (Clientes y Entrenadores)
        Route::resource('clientes', ClienteController::class)->names('clientes');
        Route::get('/clientes-pdf', [ClienteController::class, 'generarPDF'])->name('clientes.pdf');
        
        Route::resource('entrenadores', EntrenadorController::class)->names('entrenadores');
        Route::get('/entrenadores-pdf', [EntrenadorController::class, 'generarPDF'])->name('entrenadores.pdf');
    });

});

require __DIR__.'/auth.php';