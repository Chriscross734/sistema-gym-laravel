<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Los atributos que se pueden asignar masivamente.
     * Hemos añadido: avatar, peso, altura y grasa_corporal.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',          // <--- Nuevo
        'peso',            // <--- Nuevo
        'altura',          // <--- Nuevo
        'grasa_corporal',  // <--- Nuevo
    ];

    /**
     * Atributos ocultos para la serialización.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts de atributos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'peso' => 'decimal:2',
        'altura' => 'decimal:2',
        'grasa_corporal' => 'decimal:2',
    ];

    /* |--------------------------------------------------------------------------
    | ACCESSORS (Helpers Visuales)
    |--------------------------------------------------------------------------
    */

    /**
     * Obtiene la URL del avatar o una imagen por defecto.
     * Úsalo en tus vistas como: {{ auth()->user()->getAvatarUrl() }}
     */
    public function getAvatarUrl()
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }

        // Si no hay avatar, puedes usar una API de iniciales gratuita
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=ea580c&color=fff';
    }

    /* |--------------------------------------------------------------------------
    | RELACIONES NUTRICIÓN & FITNESS
    |--------------------------------------------------------------------------
    */

    /**
     * Relación con las comidas registradas.
     */
    public function comidas()
    {
        return $this->hasMany(Comida::class, 'user_id');
    }

    /**
     * Relación con el perfil de metas y macros.
     */
    public function perfilFitness()
    {
        return $this->hasOne(PerfilFitness::class, 'user_id');
    }

    /* |--------------------------------------------------------------------------
    | OTRAS RELACIONES
    |--------------------------------------------------------------------------
    */

    public function atleta()
    {
        return $this->hasOne(Atleta::class, 'user_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function healthStats()
    {
        return $this->hasMany(HealthStat::class);
    }
    
}