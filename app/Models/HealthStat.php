<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthStat extends Model
{
    protected $fillable = [
        'user_id',
        'peso_kg',
        'imc',
        'grasa_corporal',
        'musculo_kg'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}