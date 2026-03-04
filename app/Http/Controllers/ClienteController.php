<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use Barryvdh\DomPDF\Facade\Pdf;

class ClienteController extends Controller
{
    // Mostrar formulario
    public function create()
    {
        return view('clientes.create');
    }

    // Guardar registro
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|integer|min:1',
            'peso' => 'required|numeric|min:1',
            'altura' => 'required|numeric|min:1',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|unique:clientes,correo'
        ]);

        Cliente::create([
            'nombre' => $request->nombre,
            'edad' => $request->edad,
            'peso' => $request->peso,
            'altura' => $request->altura,
            'telefono' => $request->telefono,
            'correo' => $request->correo
        ]);

        return redirect()->route('clientes.create')
                         ->with('success', 'Cliente registrado correctamente');
    }

    public function edit($id)
{
    $cliente = \App\Models\Cliente::findOrFail($id);
    return view('clientes.edit', compact('cliente'));
}

public function update(Request $request, $id)
{
    $cliente = \App\Models\Cliente::findOrFail($id);

    $request->validate([
        'nombre' => 'required|string|max:255',
        'edad' => 'required|integer|min:1',
        'peso' => 'required|numeric|min:1',
        'altura' => 'required|numeric|min:1',
        'telefono' => 'nullable|string|max:20',
        'correo' => 'required|email|unique:clientes,correo,' . $cliente->id
    ]);

    $cliente->update($request->all());

    return redirect()->route('clientes.edit', $cliente->id)
                     ->with('success', 'Cliente actualizado correctamente');
}

public function destroy($id)
{
    $cliente = \App\Models\Cliente::findOrFail($id);
    $cliente->delete();

    return redirect()->route('clientes.index')
                     ->with('success', 'Cliente eliminado correctamente');
}

public function index()
{
    $clientes = \App\Models\Cliente::all();
    return view('clientes.index', compact('clientes'));
}

public function generarPDF()
{
    $clientes = \App\Models\Cliente::all();

    $pdf = Pdf::loadView('clientes.pdf', compact('clientes'));

    return $pdf->download('clientes.pdf');
}
}