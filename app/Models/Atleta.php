<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Atleta extends Model
{
    use SoftDeletes;

    protected $table = 'atletas'; 

    protected $fillable = [
        'user_id', 
        'plan_tipo', 
        'registro_agua',
        'vence_el', 
        'codigo_qr', 
        'peso_kg',
        'registro_agua' // <--- AGREGA ESTO AQUÍ
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}