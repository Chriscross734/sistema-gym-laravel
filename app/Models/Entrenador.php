<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entrenador extends Model
{
    use SoftDeletes;
    protected $table = 'entrenadores';

    protected $fillable = [
        'nombre',
        'especialidad',
        'experiencia',
        'telefono',
        'correo'
    ];
}