<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perfil_fitness', function (Blueprint $table) {
            // Añadimos solo las columnas que faltan
            $table->integer('meta_proteinas')->nullable()->after('calorias_diarias');
            $table->integer('meta_carbohidratos')->nullable()->after('meta_proteinas');
            $table->integer('meta_grasas')->nullable()->after('meta_carbohidratos');
            $table->decimal('meta_agua', 3, 1)->default(2.5)->after('meta_grasas');
        });
    }

    public function down(): void
    {
        Schema::table('perfil_fitness', function (Blueprint $table) {
            // Esto sirve por si alguna vez quieres deshacer este paso (rollback)
            $table->dropColumn(['meta_proteinas', 'meta_carbohidratos', 'meta_grasas', 'meta_agua']);
        });
    }
};