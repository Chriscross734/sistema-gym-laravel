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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->string('transaction_id')->unique();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('plan_nombre'); // Standard, Cyber Pro, Business
        $table->string('metodo_pago'); // visa, mastercard, etc.
        $table->decimal('monto', 8, 2);
        $table->enum('estado', ['COMPLETADO', 'EN PROCESO', 'FALLIDO'])->default('EN PROCESO');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
