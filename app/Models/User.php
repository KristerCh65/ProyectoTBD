<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const TIPOS = ['Admin' => 'Administrador', 'Register' => 'Registrador'];

    protected $fillable = ['name', 'last_name', 'username', 'type_user', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    public function esAdmin(): bool
    {
        return $this->type_user === 'Admin';
    }
}
