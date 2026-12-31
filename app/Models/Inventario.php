<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Existencias de un artículo en un material
class Inventario extends Model
{
    protected $fillable = ['articulo_id', 'material_id', 'cantidad'];

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(Articulo::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(Detalle::class);
    }
}
