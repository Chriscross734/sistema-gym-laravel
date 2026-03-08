<?php

namespace App\Http\Controllers;

use App\Models\Comida;
use App\Models\PerfilFitness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DietaController extends Controller
{
    /**
     * Muestra la pantalla de Nutrición Inteligente con datos reales y gráficas.
     */
    public function index() 
    {
        $perfil = auth()->user()->perfilFitness;
        $comidasHoy = auth()->user()->comidas()->whereDate('created_at', today())->get();

        // Metas (Si no hay perfil, ponemos valores estándar)
        $metaKcal = $perfil->calorias_diarias ?? 2500;
        $metaProt = $perfil->meta_proteinas ?? 150;
        $metaCarb = $perfil->meta_carbohidratos ?? 250;
        $metaGras = $perfil->meta_grasas ?? 70;

        // Consumo Actual (Solo lo marcado como completado)
        $actualKcal = $comidasHoy->where('completado', true)->sum('calorias');
        $actualProt = $comidasHoy->where('completado', true)->sum('proteinas');
        $actualCarb = $comidasHoy->where('completado', true)->sum('carbohidratos');
        $actualGras = $comidasHoy->where('completado', true)->sum('grasas');

        $kcalRestantes = $metaKcal - $actualKcal;

        // Estructura de Macros para las barras y la dona
        $macros = [
            'Proteínas' => [
                'actual' => $actualProt,
                'meta' => $metaProt,
                'porc' => $metaProt > 0 ? min(100, ($actualProt / $metaProt) * 100) : 0,
                'color' => 'orange-600'
            ],
            'Carbohidratos' => [
                'actual' => $actualCarb,
                'meta' => $metaCarb,
                'porc' => $metaCarb > 0 ? min(100, ($actualCarb / $metaCarb) * 100) : 0,
                'color' => 'blue-500'
            ],
            'Grasas' => [
                'actual' => $actualGras,
                'meta' => $metaGras,
                'porc' => $metaGras > 0 ? min(100, ($actualGras / $metaGras) * 100) : 0,
                'color' => 'yellow-500'
            ],
        ];

        // --- LÓGICA DE GRÁFICA SEMANAL ---
        $registrosSemanales = auth()->user()->comidas()
            ->where('completado', true)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as fecha, SUM(calorias) as total')
            ->groupBy('fecha')
            ->get()
            ->pluck('total', 'fecha');

        $graficaSemanal = [];
        for ($i = 6; $i >= 0; $i--) {
            $fechaObj = now()->subDays($i);
            $fechaKey = $fechaObj->format('Y-m-d');
            
            $consumo = $registrosSemanales[$fechaKey] ?? 0;
            $porcentaje = ($metaKcal > 0) ? ($consumo / $metaKcal) * 100 : 0;

            $graficaSemanal[] = [
                'dia' => $fechaObj->isoFormat('ddd'), // Lun, Mar, etc.
                'porcentaje' => min(100, $porcentaje),
                'consumo' => $consumo,
                'esHoy' => $i === 0
            ];
        }

        return view('loggiado.dieta', compact(
            'macros', 
            'kcalRestantes', 
            'comidasHoy', 
            'perfil', 
            'graficaSemanal', 
            'metaKcal'
        ));
    }

    /**
     * Procesa el botón "Registrar" para completar una comida.
     */
    public function completarComida($id)
    {
        $comida = Comida::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $comida->update(['completado' => true]);

        return redirect()->route('dieta')->with('success', '¡Comida registrada en tu plan!');
    }

    /**
     * Guarda una nueva comida personalizada.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required',
            'hora' => 'required',
            'calorias' => 'required|integer',
        ]);

        Comida::create([
            'user_id' => auth()->id(),
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'descripcion' => 'Registro personalizado',
            'calorias' => $request->calorias,
            'proteinas' => $request->proteinas ?? 0,
            'carbohidratos' => $request->carbos ?? 0,
            'grasas' => $request->grasas ?? 0,
            'hora' => $request->hora,
            'completado' => false,
        ]);

        return redirect()->route('dieta')->with('success', '¡Comida añadida!');
    }

    /**
     * Calcula y guarda las metas fitness del usuario.
     */
    public function actualizarMetas(Request $request) 
    {
        $data = $request->validate([
            'edad' => 'required|integer',
            'genero' => 'required',
            'peso_actual' => 'required|numeric',
            'peso_objetivo' => 'required|numeric',
            'estatura' => 'required|integer',
            'nivel_actividad' => 'required',
            'objetivo' => 'required'
        ]);

        // 1. Cálculo de Calorías (Harris-Benedict)
        if ($data['genero'] == 'hombre') {
            $tmb = 88.36 + (13.4 * $data['peso_actual']) + (4.8 * $data['estatura']) - (5.7 * $data['edad']);
        } else {
            $tmb = 447.59 + (9.2 * $data['peso_actual']) + (3.1 * $data['estatura']) - (4.3 * $data['edad']);
        }

        $factores = ['sedentario' => 1.2, 'ligero' => 1.375, 'moderado' => 1.55, 'intenso' => 1.725];
        $mantenimiento = $tmb * ($factores[$data['nivel_actividad']] ?? 1.2);

        $kcalFinales = match($data['objetivo']) {
            'perder' => $mantenimiento - 500,
            'ganar'  => $mantenimiento + 500,
            default  => $mantenimiento
        };

        // 2. Cálculo de Macros Automático
        $protGramos = $data['peso_actual'] * 2; 
        $grasGramos = $data['peso_actual'] * 0.8;
        $carbsGramos = ($kcalFinales - ($protGramos * 4) - ($grasGramos * 9)) / 4;

        PerfilFitness::updateOrCreate(
            ['user_id' => auth()->id()],
            array_merge($data, [
                'calorias_diarias' => round($kcalFinales),
                'meta_proteinas' => round($protGramos),
                'meta_carbohidratos' => round($carbsGramos),
                'meta_grasas' => round($grasGramos),
            ])
        );

        return redirect()->back()->with('success', '¡Perfil Fitness actualizado!');
    }
    public function destroy($id)
{
    $comida = Comida::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();
    $comida->delete();

    return redirect()->back()->with('success', 'Registro eliminado correctamente.');
}
}