<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Atleta;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Contamos atletas reales (excluyendo los que están en la "papelera" por SoftDelete)
        $totalAtletas = User::where('role', 'atleta')->count();
        
        // 2. Contamos suscripciones Cyber Pro
        $atletasPro = Atleta::where('plan_tipo', 'Cyber Pro')->count();
        
        // 3. Obtenemos los últimos 4 registros para el sidebar de "Logs"
        $ultimosAtletas = User::where('role', 'atleta')
                              ->with('atleta')
                              ->latest()
                              ->take(4)
                              ->get();

        // IMPORTANTE: Retornamos 'admin.adminIndex' que es el nombre de tu archivo Blade
        return view('admin.adminIndex', compact('totalAtletas', 'atletasPro', 'ultimosAtletas'));
    }
}