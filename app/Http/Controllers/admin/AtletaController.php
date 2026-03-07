<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Atleta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Necesario para la transacción
use Illuminate\Support\Facades\Hash; // Necesario para encriptar password
use Illuminate\Support\Str; // Necesario para generar el código QR random

class AtletaController extends Controller
{
    public function index()
{
    // Buscamos usuarios con rol atleta y cargamos su relación de la tabla 'atletas'
    $atletas = User::where('role', 'atleta')
                   ->with('atleta') // Esto evita el error de "propiedad no encontrada"
                   ->latest() 
                   ->get();

    return view('admin.atletas.index', compact('atletas'));
}

    public function store(Request $request)
    {
        // 1. Validar los datos
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:8',
            'plan_tipo' => 'required',
            'vence_el'  => 'required|date',
            'peso_kg'   => 'nullable|numeric',
        ]);

        try {
            // El DB::transaction asegura que si falla el paso 3, se borre el paso 2 (integridad total)
            DB::transaction(function () use ($request) {
                
                // 2. Crear el Usuario base (para el Login)
                $user = User::create([
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'password' => Hash::make($request->password),
                    'role'     => 'atleta',
                ]);

                // 3. Crear el Perfil Bio-métrico vinculado al usuario
                // El método atleta() viene de la relación que definiremos abajo
                $user->atleta()->create([
                    'plan_tipo' => $request->plan_tipo,
                    'vence_el'  => $request->vence_el,
                    'codigo_qr' => 'QR-' . strtoupper(Str::random(8)),
                    'peso_kg'   => $request->peso_kg,
                ]);
            });

            return back()->with('success', 'Atleta sincronizado con éxito.');

        } catch (\Exception $e) {
            // Si algo sale mal, devolvemos el error
            return back()->with('error', 'Error en la matriz de datos: ' . $e->getMessage());
        }
    }
    public function destroy($id)
{
    try {
        $user = User::findOrFail($id);
        
        // Al tener SoftDeletes en ambos, se ocultan pero la data sigue ahí
        $user->atleta()->delete(); 
        $user->delete(); 

        return back()->with('success', 'Atleta desconectado del sistema (Acceso restringido).');
    } catch (\Exception $e) {
        return back()->with('error', 'Error al intentar ocultar: ' . $e->getMessage());
    }
}
public function update(Request $request, $id)
{
    // 1. Validar los datos que vienen del formulario
    $request->validate([
        'name'      => 'required|string|max:255',
        'email'     => 'required|email|unique:users,email,' . $id,
        'plan_tipo' => 'required',
        'vence_el'  => 'required|date',
    ]);

    // 2. Buscar al usuario (Atleta)
    $user = User::findOrFail($id);

    // 3. Actualizar datos básicos del User
    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
    ]);

    // 4. Actualizar datos específicos de la tabla 'atletas' (relación)
    // Asumiendo que tu modelo User tiene una relación llamada 'atleta'
    if ($user->atleta) {
        $user->atleta->update([
            'plan_tipo' => $request->plan_tipo,
            'vence_el'  => $request->vence_el,
        ]);
    }

    // 5. Redirigir con el mensaje Cyberpunk de éxito
    return redirect()->route('admin.atletas')
                     ->with('success', 'BIO-DATA ACTUALIZADA: PROTOCOLO COMPLETADO');
}
public function show($id)
{
    $atleta = User::with(['atleta', 'healthStats' => function($query) {
        $query->orderBy('created_at', 'asc');
    }])->findOrFail($id);

    return view('admin.atletas.show', compact('atleta'));
}
public function storeStat(Request $request, $id)
{
    $request->validate([
        'peso_kg' => 'required|numeric',
        'altura'  => 'required|numeric', // Para calcular el IMC dinámicamente
    ]);

    $imc = $request->peso_kg / ($request->altura * $request->altura);

    \App\Models\HealthStat::create([
        'user_id' => $id,
        'peso_kg' => $request->peso_kg,
        'imc'     => round($imc, 1),
        'created_at' => now(),
    ]);

    return back()->with('success', 'REGISTRO BIOMÉTRICO SINCRONIZADO');
}
}