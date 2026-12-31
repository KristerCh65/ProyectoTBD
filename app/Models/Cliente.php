<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = ['identidad', 'nombre', 'apellido', 'telefono', 'email', 'calle', 'colonia', 'ciudad', 'departamento', 'descuento'];

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class);
    }

    public function nombreCompleto(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }
}
