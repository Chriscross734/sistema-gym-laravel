<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('perfil_fitness', function (Blueprint $table) {
            $table->id();
            // Relación con el usuario (si borras al usuario, se borra su perfil)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Datos físicos para la fórmula Harris-Benedict
            $table->integer('edad');
            $table->enum('genero', ['hombre', 'mujer']);
            $table->decimal('peso_actual', 5, 2);    // Ejemplo: 85.50
            $table->decimal('peso_objetivo', 5, 2);  // Ejemplo: 80.00
            $table->integer('estatura');             // En centímetros (ej. 180)
            
            // Estilo de vida y metas
            $table->enum('nivel_actividad', [
                'sedentario', // Poco o nada de ejercicio
                'ligero',     // 1-3 días a la semana
                'moderado',   // 3-5 días a la semana
                'intenso'     // 6-7 días a la semana
            ]);
            
            $table->enum('objetivo', [
                'perder',   // Déficit calórico
                'mantener', // Mantenimiento
                'ganar'     // Superávit calórico
            ]);

            // Resultado del cálculo (se guarda para no recalcular siempre)
            $table->integer('calorias_diarias')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_fitness');
    }
};