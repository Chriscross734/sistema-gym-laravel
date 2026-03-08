<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PerfilFitness extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si sigue la convención, pero es buena práctica)
    protected $table = 'perfil_fitness';

    // Campos permitidos para guardar datos masivamente
    protected $fillable = [
        'user_id',
        'edad',
        'genero',
        'peso_actual',
        'peso_objetivo',
        'estatura',
        'nivel_actividad',
        'objetivo',
        'calorias_diarias',
        'meta_proteinas',    // <--- Nuevo
        'meta_carbohidratos', // <--- Nuevo
        'meta_grasas',       // <--- Nuevo
        'meta_agua'
    ];

    /**
     * Relación: Un perfil fitness pertenece a un Usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}