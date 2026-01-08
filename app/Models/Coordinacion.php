<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coordinacion extends Model
{
    use HasFactory;

    // Especificar el nombre de la tabla
    protected $table = 'coordinaciones';

    protected $fillable = ['nombre',
         'activo' // AGREGAR ESTO
        ];

    public function maestros(): HasMany
    {
        return $this->hasMany(Maestro::class);
    }
    
    protected $casts = [
        'activo' => 'boolean'
    ];

    /**
     * Relación: Una coordinación tiene muchos usuarios
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Scope para coordinaciones activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }
}