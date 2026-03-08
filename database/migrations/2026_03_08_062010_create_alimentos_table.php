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
    Schema::create('alimentos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->float('calorias'); // por cada 100g
        $table->float('proteinas');
        $table->float('carbos');
        $table->float('grasas');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alimentos');
    }
};
