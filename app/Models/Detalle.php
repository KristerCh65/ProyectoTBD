<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Línea de una orden. Guarda el precio del día de la venta.
class Detalle extends Model
{
    protected $fillable = ['orden_id', 'inventario_id', 'cantidad', 'precio', 'total'];

    protected $casts = ['precio' => 'decimal:2', 'total' => 'decimal:2'];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class);
    }

    public function inventario(): BelongsTo
    {
        return $this->belongsTo(Inventario::class);
    }

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class)->withPivot('precio');
    }
}
