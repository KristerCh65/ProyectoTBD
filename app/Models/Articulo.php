<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Articulo extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'marca', 'talla', 'estilo', 'color', 'precio', 'foto'];

    protected $casts = ['precio' => 'decimal:2'];

    public function inventario(): HasMany
    {
        return $this->hasMany(Inventario::class);
    }
}
