<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $planes = [
            [
                'slug' => 'standard',
                'nombre' => 'Plan Básico',
                'precio' => 29.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'cyber_pro',
                'nombre' => 'Plan Estándar',
                'precio' => 49.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'business',
                'nombre' => 'Plan Elite',
                'precio' => 79.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($planes as $plan) {
            DB::table('plans')->updateOrInsert(['slug' => $plan['slug']], $plan);
        }
    }
}