<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comida extends Model
{
    use HasFactory;

    // Esto permite que el controlador guarde los datos en estas columnas
    protected $fillable = [
        'user_id',
        'nombre',
        'tipo',
        'descripcion',
        'calorias',
        'proteinas',
        'carbohidratos',
        'grasas',
        'hora',
        'completado',
    ];

    /**
     * Relación con el usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}