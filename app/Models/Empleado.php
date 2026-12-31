<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empleado extends Model
{
    protected $fillable = ['nombre', 'apellido', 'telefono', 'email', 'calle', 'colonia', 'ciudad', 'departamento', 'foto'];

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class);
    }

    public function nombreCompleto(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }
}
