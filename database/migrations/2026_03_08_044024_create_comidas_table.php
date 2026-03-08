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
        Schema::create('comidas', function (Blueprint $table) {
            $table->id();
            // Relación con el usuario (atleta)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Información de la comida
            $table->string('nombre'); // Ej: "Omelette de claras y avena"
            $table->string('tipo');   // Ej: "Desayuno", "Pre-entreno", "Cena"
            $table->text('descripcion')->nullable(); // Los ingredientes que aparecen abajo del título
            
            // Valores nutricionales (Macros)
            $table->integer('calorias');
            $table->integer('proteinas');
            $table->integer('carbohidratos');
            $table->integer('grasas');
            
            // Control de tiempo y estado
            $table->string('hora')->nullable(); // Para mostrar el "08 AM" o "04 PM" de tu diseño
            $table->boolean('completado')->default(false); // Si ya se registró (check naranja)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comidas');
    }
};