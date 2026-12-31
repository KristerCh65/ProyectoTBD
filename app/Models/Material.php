<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $table = 'materiales';

    protected $fillable = ['descripcion'];

    public function inventario(): HasMany
    {
        return $this->hasMany(Inventario::class);
    }
}
