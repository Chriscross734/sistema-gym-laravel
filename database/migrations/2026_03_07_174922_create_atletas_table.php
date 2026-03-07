<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('atletas', function (Blueprint $table) {
        $table->id();
        // El vínculo sagrado con la tabla Users
        $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
        
        // Datos de membresía
        $table->string('stripe_id')->nullable(); // Por si luego cobras con tarjeta
        $table->string('plan_tipo')->default('Standard'); 
        $table->date('vence_el');
        
        // Datos bio-métricos (El toque Cyber)
        $table->decimal('peso_kg', 5, 2)->nullable();
        $table->integer('altura_cm')->nullable();
        $table->string('codigo_qr')->unique(); // Para el scanner de la entrada
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atletas');
    }
};
