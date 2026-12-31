<?php

namespace Database\Seeders;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Inventario;
use App\Models\Material;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Database\Seeder;

// Datos inventados para probar el sistema en tu computadora
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Usuario', 'last_name' => 'Demo', 'username' => 'demo', 'type_user' => 'Admin', 'email' => 'demo@example.com', 'password' => 'demo1234']);

        $lugar = ['colonia' => 'Centro', 'ciudad' => 'San Pedro Sula', 'departamento' => 'Cortés'];
        Cliente::create($lugar + ['identidad' => '0000-0000-00001', 'nombre' => 'Laura', 'apellido' => 'Ejemplo', 'telefono' => '0000-0001', 'email' => 'laura@example.com', 'calle' => '1 calle, 2 avenida', 'descuento' => 10]);
        Cliente::create($lugar + ['identidad' => '0000-0000-00002', 'nombre' => 'Marcos', 'apellido' => 'Prueba', 'telefono' => '0000-0002', 'calle' => '3 calle, 4 avenida', 'descuento' => 0]);
        Empleado::create($lugar + ['nombre' => 'Elena', 'apellido' => 'Muestra', 'telefono' => '0000-0003', 'email' => 'elena@example.com', 'calle' => '5 calle, 6 avenida']);

        $algodon = Material::create(['descripcion' => 'Algodón']);
        $mezclilla = Material::create(['descripcion' => 'Mezclilla']);
        $poliester = Material::create(['descripcion' => 'Poliéster']);

        Servicio::create(['tipo' => 'Bordado', 'descripcion' => 'Logo de hasta 8 cm', 'precio' => 60]);
        Servicio::create(['tipo' => 'Ajuste', 'descripcion' => 'Ruedo o ajuste de cintura', 'precio' => 45]);

        $camisa = Articulo::create(['nombre' => 'Camisa polo', 'descripcion' => 'Manga corta', 'marca' => 'Marca Uno', 'talla' => 'M', 'estilo' => 'Polo', 'color' => 'Azul', 'precio' => 350]);
        $pantalon = Articulo::create(['nombre' => 'Pantalón recto', 'descripcion' => 'Cinco bolsillos', 'marca' => 'Marca Dos', 'talla' => '32', 'estilo' => 'Casual', 'color' => 'Azul oscuro', 'precio' => 620]);
        $camiseta = Articulo::create(['nombre' => 'Camiseta deportiva', 'descripcion' => 'Secado rápido', 'marca' => 'Marca Uno', 'talla' => 'L', 'estilo' => 'Deportivo', 'color' => 'Gris', 'precio' => 240.50]);

        Inventario::create(['articulo_id' => $camisa->id, 'material_id' => $algodon->id, 'cantidad' => 24]);
        Inventario::create(['articulo_id' => $camisa->id, 'material_id' => $poliester->id, 'cantidad' => 4]);
        Inventario::create(['articulo_id' => $pantalon->id, 'material_id' => $mezclilla->id, 'cantidad' => 15]);
        Inventario::create(['articulo_id' => $camiseta->id, 'material_id' => $poliester->id, 'cantidad' => 30]);
    }
}
