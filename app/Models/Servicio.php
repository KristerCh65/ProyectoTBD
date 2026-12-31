<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    protected $fillable = ['tipo', 'descripcion', 'precio'];

    protected $casts = ['precio' => 'decimal:2'];

    public function detalles(): BelongsToMany
    {
        return $this->belongsToMany(Detalle::class);
    }
}
