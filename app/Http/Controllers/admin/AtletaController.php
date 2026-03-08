<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AtletaController extends Controller
{
    /**
     * Listado de atletas para la matriz de administración.
     */
    public function index()
    {
        $atletas = User::where('role', 'atleta')->with('atleta')->latest()->get();
        return view('admin.atletas.index', compact('atletas'));
    }

    /**
     * Registro de nuevo atleta con transacción de pago y perfil.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:8',
            'plan_tipo' => 'required',
            'vence_el'  => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'atleta',
            ]);

            $user->atleta()->create([
                'plan_tipo' => $request->plan_tipo,
                'vence_el'  => $request->vence_el,
                'codigo_qr' => 'QR-' . strtoupper(Str::random(8)),
            ]);

            $plan = DB::table('plans')->where('slug', $request->plan_tipo)->first();
            $precio = $plan ? $plan->precio : 0;

            Payment::create([
                'user_id'        => $user->id,
                'monto'          => $precio,
                'estado'         => 'COMPLETADO',
                'plan_nombre'    => $request->plan_tipo,
                'transaction_id' => 'TRX-' . strtoupper(Str::random(10)),
                'metodo_pago'    => 'SISTEMA_ADMIN'
            ]);

            DB::commit();
            return redirect()->route('admin.atletas')->with('success', 'ATLETA REGISTRADO Y PAGO SINCRONIZADO');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'FALLO TÉCNICO: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Inspeccionar perfil detallado del atleta (El "Ojo").
     */
    public function show($id)
    {
        $atleta = User::with(['atleta', 'healthStats'])->findOrFail($id);
        return view('admin.atletas.show', compact('atleta'));
    }

    /**
     * Actualizar datos del atleta (El "Lápiz").
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        if ($user->atleta) {
            $user->atleta->update([
                'plan_tipo' => $request->plan_tipo,
                'vence_el'  => $request->vence_el,
            ]);
        }

        return redirect()->route('admin.atletas')->with('success', 'REGISTRO ACTUALIZADO EN LA MATRIZ');
    }

    /**
     * Eliminar atleta (El "Bote de basura").
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete(); // SoftDelete si está configurado, si no, borrado físico.

        return redirect()->route('admin.atletas')->with('success', 'ATLETA PURGADO DEL SISTEMA');
    }

    /**
     * Guardar estadísticas biométricas (Peso/Altura).
     */
    public function storeStat(Request $request, $id)
    {
        $request->validate([
            'peso_kg' => 'required|numeric|min:1',
            'altura'  => 'required|numeric|min:1',
        ]);

        DB::table('health_stats')->insert([
            'user_id'    => $id,
            'peso_kg'    => $request->peso_kg,
            'altura'     => $request->altura,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'BIOMETRÍA ACTUALIZADA: DATOS SINCRONIZADOS');
    }

    /**
     * Generar Carnet Digital para el propio Atleta (Ruta /mi-carnet).
     */
    public function miCarnet()
    {
        $user = auth()->user();
        
        if (!$user->atleta) {
            $user->atleta = (object)[
                'plan_tipo' => 'Atleta Pro',
                'codigo_qr' => 'GB-' . $user->id . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'vence_el' => now()->addMonths(1)
            ];
        }

        $qrCode = QrCode::size(200)
            ->color(0, 0, 0)
            ->margin(1)
            ->generate($user->atleta->codigo_qr);

        return view('loggiado.carnet', compact('user', 'qrCode'));
    }
    public function actualizarHidratacion(Request $request)
{
    $user = auth()->user();
    $atleta = $user->atleta; // Tu relación con la tabla atletas
    
    // Sumamos la cantidad enviada (ej: 0.25 o 0.50 litros)
    $nuevaCantidad = ($atleta->registro_agua ?? 0) + $request->cantidad;
    
    $atleta->update([
        'registro_agua' => $nuevaCantidad
    ]);

    return response()->json([
        'nueva_cantidad' => number_format($nuevaCantidad, 1),
        'porcentaje' => min(($nuevaCantidad / 3) * 100, 100) // Suponiendo meta de 3L
    ]);
}
}