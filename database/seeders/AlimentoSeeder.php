<?php

namespace Database\Seeders;

use App\Models\Alimento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AlimentoSeeder extends Seeder
{
    public function run()
    {
        // PASO 1: Limpieza quirúrgica de la tabla
        // Desactivamos llaves foráneas momentáneamente para evitar errores de restricción
        Schema::disableForeignKeyConstraints();
        Alimento::truncate(); 
        Schema::enableForeignKeyConstraints();

        // PASO 2: Definición de Bases (Macros por 100g)
        $bases = [
            ['n' => 'Pechuga de Pollo', 'c' => 165, 'p' => 31, 'ch' => 0, 'g' => 3.6],
            ['n' => 'Carne de Res Magra', 'c' => 250, 'p' => 26, 'ch' => 0, 'g' => 15],
            ['n' => 'Lomo de Cerdo', 'c' => 143, 'p' => 26, 'ch' => 0, 'g' => 3.5],
            ['n' => 'Salmón Fresco', 'c' => 208, 'p' => 20, 'ch' => 0, 'g' => 13],
            ['n' => 'Atún en Lata (Agua)', 'c' => 116, 'p' => 26, 'ch' => 0, 'g' => 1],
            ['n' => 'Huevo Entero', 'c' => 155, 'p' => 13, 'ch' => 1.1, 'g' => 11],
            ['n' => 'Claras de Huevo', 'c' => 52, 'p' => 11, 'ch' => 0.7, 'g' => 0.2],
            ['n' => 'Arroz Blanco', 'c' => 130, 'p' => 2.7, 'ch' => 28, 'g' => 0.3],
            ['n' => 'Arroz Integral', 'c' => 111, 'p' => 2.6, 'ch' => 23, 'g' => 0.9],
            ['n' => 'Avena en Hojuelas', 'c' => 389, 'p' => 16.9, 'ch' => 66, 'g' => 6.9],
            ['n' => 'Papa Blanca', 'c' => 77, 'p' => 2, 'ch' => 17, 'g' => 0.1],
            ['n' => 'Camote / Batata', 'c' => 86, 'p' => 1.6, 'ch' => 20, 'g' => 0.1],
            ['n' => 'Pasta Integral', 'c' => 124, 'p' => 5.3, 'ch' => 25, 'g' => 1.5],
            ['n' => 'Lentejas Cocidas', 'c' => 116, 'p' => 9, 'ch' => 20, 'g' => 0.4],
            ['n' => 'Aguacate Hass', 'c' => 160, 'p' => 2, 'ch' => 9, 'g' => 15],
            ['n' => 'Mantequilla de Maní', 'c' => 588, 'p' => 25, 'ch' => 20, 'g' => 50],
            ['n' => 'Yogur Griego Sin Azúcar', 'c' => 59, 'p' => 10, 'ch' => 3.6, 'g' => 0.4],
            ['n' => 'Whey Protein (Scoop)', 'c' => 380, 'p' => 80, 'ch' => 5, 'g' => 3],
            ['n' => 'Pan de Ezequiel', 'c' => 250, 'p' => 12, 'ch' => 40, 'g' => 3],
            ['n' => 'Tofu Firme', 'c' => 144, 'p' => 15, 'ch' => 3.9, 'g' => 8],
        ];

        // PASO 3: Modificadores de preparación y marcas
        $modificadores = [
            'a la Plancha', 'al Horno', 'Hervido', 'al Vapor', 'en Air Fryer', 
            'Estilo Meal Prep', 'con Sal de Mar', 'Pobre en Sodio', 'Orgánico', 
            'Marca Fit', 'Pro Grade', 'Corte Premium', 'con Especias'
        ];

        $registrosCreados = 0;

        // Generamos combinaciones lógicas primero
        foreach ($bases as $base) {
            foreach ($modificadores as $mod) {
                if ($registrosCreados >= 500) break 2;

                Alimento::create([
                    'nombre'    => "{$base['n']} {$mod}",
                    'calorias'  => $base['c'],
                    'proteinas' => $base['p'],
                    'carbos'    => $base['ch'],
                    'grasas'    => $base['g'],
                ]);
                $registrosCreados++;
            }
        }

        // Si faltan para llegar a 500, rellenamos con variaciones específicas
        while ($registrosCreados < 500) {
            $base = $bases[array_rand($bases)];
            Alimento::create([
                'nombre'    => "{$base['n']} Var. #" . ($registrosCreados + 1),
                'calorias'  => $base['c'] + rand(-2, 2),
                'proteinas' => max(0, $base['p'] + (rand(-5, 5) / 10)),
                'carbos'    => max(0, $base['ch'] + (rand(-5, 5) / 10)),
                'grasas'    => max(0, $base['g'] + (rand(-5, 5) / 10)),
            ]);
            $registrosCreados++;
        }
    }
}