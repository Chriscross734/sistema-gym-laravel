<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Atleta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Cargamos al usuario con sus relaciones para evitar el problema N+1
        // Incluimos 'comidas' y 'perfilFitness' para los cálculos de hoy
        $user = User::with(['atleta', 'comidas', 'perfilFitness'])->find(Auth::id());

        // --- LÓGICA DE NUTRICIÓN (NUEVO) ---
        
        // Obtenemos la meta del perfil o usamos 2000 como base
        $metaCalorias = $user->perfilFitness->calorias_objetivo ?? 2000;
        
        // Sumamos las calorías de las comidas registradas HOY
        $consumidoHoy = $user->comidas()
            ->whereDate('created_at', Carbon::today())
            ->sum('calorias');

        // Calculamos lo que falta (asegurando que no sea negativo)
        $caloriasRestantes = max(0, $metaCalorias - $consumidoHoy);
        
        // Porcentaje para la barra de progreso visual
        $porcentajeConsumido = ($metaCalorias > 0) ? ($consumidoHoy / $metaCalorias) * 100 : 0;

        // --- DATOS DEL ATLETA ---
        
        $esfuerzoDiario = $consumidoHoy; // Ahora el esfuerzo diario es real basado en lo comido
        $hidratacion = $user->atleta->registro_agua ?? 2.5;
        $rendimientoSubida = 12; 

        // Gráfica de frecuencia (puedes luego conectarlo a una tabla de 'entrenos')
        $frecuencia = [15, 40, 60, 100, 30, 20, 75]; 

        // --- LÓGICA PARA EL ADMIN ---
        
        $totalAtletas = 0;
        $atletasPro = 0;
        $ultimosAtletas = collect();

        if ($user->role === 'admin') {
            $totalAtletas = User::where('role', 'atleta')->count();
            $atletasPro = Atleta::where('plan_tipo', 'Cyber Pro')->count();
            $ultimosAtletas = User::where('role', 'atleta')
                                  ->with('atleta')
                                  ->latest()
                                  ->take(4)
                                  ->get();
        }

        // 4. Retorno unificado con las nuevas variables de calorías
        return view('loggiado.dashboard', compact(
            'user', 
            'totalAtletas', 
            'atletasPro', 
            'ultimosAtletas',
            'esfuerzoDiario',
            'hidratacion',
            'rendimientoSubida',
            'frecuencia',
            'caloriasRestantes',
            'metaCalorias',
            'porcentajeConsumido'
        ));
    }
    // app/Http/Controllers/DashboardController.php

public function actualizarHidratacion(\Illuminate\Http\Request $request)
{
    try {
        $user = auth()->user();
        
        // Buscamos al atleta por user_id. Si no existe, lo crea automáticamente.
        $atleta = \App\Models\Atleta::firstOrCreate(
    ['user_id' => $user->id],
    [
        'plan_tipo' => 'Básico',
        'registro_agua' => 0,
        'codigo_qr' => 'TEMP-' . uniqid() // Le damos un valor temporal único
    ]
);

        $actual = floatval($atleta->registro_agua ?? 0);
        $sumar = floatval($request->input('cantidad'));
        $nuevaCantidad = $actual + $sumar;

        $atleta->update([
            'registro_agua' => $nuevaCantidad
        ]);

        return response()->json([
            'nueva_cantidad' => number_format($nuevaCantidad, 1),
            'porcentaje' => min(($nuevaCantidad / 3) * 100, 100)
        ], 200);

    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
}