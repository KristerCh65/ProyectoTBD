<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orden extends Model
{
    protected $table = 'ordenes';

    protected $fillable = ['cliente_id', 'empleado_id', 'fecha', 'subtotal', 'descuento', 'total', 'anulada'];

    protected $casts = ['fecha' => 'date', 'subtotal' => 'decimal:2', 'total' => 'decimal:2', 'anulada' => 'boolean'];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(Detalle::class);
    }
}
