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
    Schema::create('health_stats', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->decimal('peso_kg', 8, 2); // Aquí es donde faltaba la columna
        $table->decimal('imc', 8, 2)->nullable();
        $table->decimal('grasa_corporal', 5, 2)->nullable();
        $table->decimal('musculo_kg', 8, 2)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_stats');
    }
};
