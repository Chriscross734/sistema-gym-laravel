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
    Schema::table('atletas', function (Blueprint $table) {
        // Añadimos la columna de agua si no existe
        if (!Schema::hasColumn('atletas', 'registro_agua')) {
            $table->decimal('registro_agua', 8, 2)->default(0)->after('user_id');
        }
        
        // Hacemos que el código QR sea opcional para que no bloquee el registro
        $table->string('codigo_qr')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            //
        });
    }
};
