<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalizadorController extends Controller
{
    public function index()
    {
        return view('analizador');
    }

    public function analizar(Request $request)
    {
        // 1️⃣ Validar
        $request->validate([
            'texto' => 'required'
        ]);

        $textoOriginal = $request->input('texto');

        // 2️⃣ Normalizar texto
        $texto = mb_strtolower($textoOriginal, 'UTF-8');

        // Reemplazar vocales con acento
        $buscar = ['á','é','í','ó','ú'];
        $reemplazar = ['a','e','i','o','u'];
        $texto = str_replace($buscar, $reemplazar, $texto);

        // Inicializar contadores
        $vocales = [
            'a' => 0,
            'e' => 0,
            'i' => 0,
            'o' => 0,
            'u' => 0
        ];

        $totalVocales = 0;
        $totalCaracteres = 0;

        // 3️⃣ Recorrer carácter por carácter
        for ($i = 0; $i < strlen($texto); $i++) {

            $caracter = $texto[$i];

            // Contar solo letras (ignorar números, espacios y símbolos)
            if (ctype_alpha($caracter)) {

                $totalCaracteres++;

                if (array_key_exists($caracter, $vocales)) {
                    $vocales[$caracter]++;
                    $totalVocales++;
                }
            }
        }

        // 4️⃣ Calcular porcentajes
        $porcentajes = [];

        if ($totalVocales > 0) {
            foreach ($vocales as $vocal => $cantidad) {
                $porcentajes[$vocal] = round(($cantidad / $totalVocales) * 100, 2);
            }
        }

        // 5️⃣ Vocal más usada
        $vocalMasUsada = null;

        if ($totalVocales > 0) {
            $vocalMasUsada = array_keys($vocales, max($vocales))[0];
        }

        return view('analizador', compact(
            'totalVocales',
            'vocales',
            'porcentajes',
            'vocalMasUsada',
            'totalCaracteres'
        ));
    }
}