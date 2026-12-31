<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CrearAdmin extends Command
{
    protected $signature = 'usuarios:admin';

    protected $description = 'Crea un usuario administrador';

    public function handle(): int
    {
        $datos = [
            'name' => $this->ask('Nombre'),
            'last_name' => $this->ask('Apellido'),
            'username' => $this->ask('Usuario'),
            'email' => $this->ask('Correo'),
            'password' => $this->secret('Contraseña (8 caracteres o más)'),
        ];

        $validador = Validator::make($datos, [
            'name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'username' => 'required|alpha_dash:ascii|max:15|unique:users',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validador->fails()) {
            foreach ($validador->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create($datos + ['type_user' => 'Admin']);
        $this->info('Administrador creado.');

        return self::SUCCESS;
    }
}
