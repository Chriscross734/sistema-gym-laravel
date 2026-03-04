<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entrenador;
use Barryvdh\DomPDF\Facade\Pdf;
class EntrenadorController extends Controller
{
    public function create()
    {
        return view('entrenadores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'especialidad' => 'required|string|max:255',
            'experiencia' => 'required|integer|min:0',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|unique:entrenadores,correo'
        ]);

        Entrenador::create($request->all());

        return redirect()->route('entrenadores.create')
                         ->with('success', 'Entrenador registrado correctamente');
    }

    public function edit($id)
{
    $entrenador = \App\Models\Entrenador::findOrFail($id);
    return view('entrenadores.edit', compact('entrenador'));
}

public function update(Request $request, $id)
{
    $entrenador = \App\Models\Entrenador::findOrFail($id);

    $request->validate([
        'nombre' => 'required|string|max:255',
        'especialidad' => 'required|string|max:255',
        'experiencia' => 'required|integer|min:0',
        'telefono' => 'nullable|string|max:20',
        'correo' => 'required|email|unique:entrenadores,correo,' . $entrenador->id
    ]);

    $entrenador->update($request->all());

    return redirect()->route('entrenadores.edit', $entrenador->id)
                     ->with('success', 'Entrenador actualizado correctamente');
}

public function destroy($id)
{
    $entrenador = \App\Models\Entrenador::findOrFail($id);
    $entrenador->delete();

    return redirect()->route('entrenadores.index')
                     ->with('success', 'Entrenador eliminado correctamente');
}

public function index()
{
    $entrenadores = \App\Models\Entrenador::all();
    return view('entrenadores.index', compact('entrenadores'));
}

public function generarPDF()
{
    $entrenadores = \App\Models\Entrenador::all();

    $pdf = Pdf::loadView('entrenadores.pdf', compact('entrenadores'));

    return $pdf->download('entrenadores.pdf');
}
}