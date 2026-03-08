<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscribicionesController extends Controller
{
    public function index()
    {
        $pagos = Payment::with('user')->latest()->take(10)->get();
        $ingresosHoy = Payment::whereDate('created_at', Carbon::today())
            ->where('estado', 'COMPLETADO')
            ->sum('monto');
        
        $planes = DB::table('plans')->pluck('precio', 'slug');

        return view('admin.subscripciones.index', compact('pagos', 'ingresosHoy', 'planes'));
    }

    // ELIMINAMOS EL MÉTODO UP() DE AQUÍ PORQUE VA EN LA MIGRACIÓN

    public function updatePrice(Request $request)
    {
        $request->validate([
            'plan_nombre' => 'required|string',
            'nuevo_precio' => 'required|numeric|min:0',
        ]);

        DB::table('plans')->updateOrInsert(
            ['slug' => $request->plan_nombre],
            [
                'precio' => $request->nuevo_precio, 
                'nombre' => ucfirst(str_replace('_', ' ', $request->plan_nombre)), 
                'updated_at' => now(),
                'created_at' => now()
            ]
        );

        return back()->with('success', "SISTEMA ACTUALIZADO: NUEVA TARIFA APLICADA");
    }

    public function report()
    {
        return back()->with('success', "GENERANDO REPORTE FISCAL... ESPERE UN MOMENTO");
    }
}