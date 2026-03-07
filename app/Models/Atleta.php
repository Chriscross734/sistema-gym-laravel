<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 1. Importar la funcionalidad

class Atleta extends Model
{
    use SoftDeletes; // 2. Activar el borrado lógico dentro de la clase

    protected $fillable = [
        'user_id', 
        'plan_tipo', 
        'vence_el', 
        'codigo_qr', 
        'peso_kg'
    ];

    /**
     * Relación inversa: El perfil de atleta pertenece a un Usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}