<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Atleta;
use Illuminate\Support\Str;

class AtletaSeeder extends Seeder
{
    public function run()
    {
        // 1. Buscamos a tu usuario Iván (o el primero que encuentres)
        $user = User::where('email', 'ivan@gmail.com')->first() ?: User::first();

        if ($user) {
            // 2. Creamos o actualizamos sus datos de atleta
            Atleta::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'plan_tipo' => 'Atleta Pro',
                    'vence_el' => now()->addMonths(6),
                    'peso_kg' => 78.5,
                    'altura_cm' => 180,
                    'codigo_qr' => 'GB-' . strtoupper(Str::random(6)),
                    'pasos_hoy' => 7842, // Datos reales para tu dashboard
                    'calorias_hoy' => 1520,
                ]
            );
        }
    }
}