<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalizadorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EntrenadorController;

Route::get('/', function () {
    return view('/welcome'); 

});
Route::get('/analizador', [AnalizadorController::class, 'index'])->name('analizador.index');
Route::post('/analizador', [AnalizadorController::class, 'analizar'])->name('analizador.analizar');

Route::get('/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes/store', [ClienteController::class, 'store'])->name('clientes.store');
Route::get('/clientes/{id}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
Route::put('/clientes/{id}', [ClienteController::class, 'update'])->name('clientes.update');
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');

Route::get('/entrenadores/create', [EntrenadorController::class, 'create'])->name('entrenadores.create');
Route::post('/entrenadores', [EntrenadorController::class, 'store'])->name('entrenadores.store');
Route::get('/entrenadores/{id}/edit', [EntrenadorController::class, 'edit'])->name('entrenadores.edit');
Route::put('/entrenadores/{id}', [EntrenadorController::class, 'update'])->name('entrenadores.update');
Route::delete('/entrenadores/{id}', [EntrenadorController::class, 'destroy'])->name('entrenadores.destroy');
Route::get('/entrenadores', [EntrenadorController::class, 'index'])->name('entrenadores.index');
Route::delete('/entrenadores/{id}', [EntrenadorController::class, 'destroy'])->name('entrenadores.destroy');
Route::get('/clientes/pdf', [ClienteController::class, 'generarPDF'])
     ->name('clientes.pdf');

Route::get('/entrenadores/pdf', [EntrenadorController::class, 'generarPDF'])
     ->name('entrenadores.pdf');

     Route::get('/rutinas', function () {
    return view('Rutinas.rutinasVista');
}); // <-- Aquí faltaba cerrar la llave y el paréntesis

// Ruta para Sobre Nosotros
     Route::get('/nosotros', function () {
    return view('sobreNosotros.sobre');
});
    // Ruta para la Tienda
Route::get('/tienda', function () {
    // Esto busca el archivo en: resources/views/Tienda/index.blade.php
    return view('Tienda.Tindex');
});
Route::get('/precios', function () {
    // Esto busca: resources/views/Precios/index.blade.php
    return view('Pricing.precios');
});
    Route::get('/dashboard', function () {
    return view('loggiado.dashboard');
})->middleware(['auth'])->name('dashboard');
Route::get('/entrenamientos', function () {
    return view('loggiado.entrenamientos');
})->middleware(['auth'])->name('entrenamientos');
Route::get('/dieta', function () {
    return view('loggiado.dieta');
})->middleware(['auth'])->name('dieta');
Route::get('/horario', function () {
    return view('loggiado.horario');
})->middleware(['auth'])->name('horario');

// Al final de tu archivo web.php
require __DIR__.'/auth.php';