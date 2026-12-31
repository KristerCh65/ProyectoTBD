<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('identidad', 20)->unique();
            $table->string('nombre');
            $table->string('apellido')->nullable();
            $table->string('telefono');
            $table->string('email')->nullable();
            $table->string('calle');
            $table->string('colonia');
            $table->string('ciudad');
            $table->string('departamento');
            $table->unsignedTinyInteger('descuento')->default(0);
            $table->timestamps();
        });
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('telefono');
            $table->string('email')->nullable();
            $table->string('calle');
            $table->string('colonia');
            $table->string('ciudad');
            $table->string('departamento');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('tipo');
            $table->string('descripcion');
            $table->decimal('precio', 10, 2)->default(0);
            $table->timestamps();
        });
        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion')->unique();
            $table->timestamps();
        });
        Schema::create('articulos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('marca')->nullable();
            $table->string('talla')->nullable();
            $table->string('estilo')->nullable();
            $table->string('color')->nullable();
            $table->decimal('precio', 10, 2);
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articulos');
        Schema::dropIfExists('materiales');
        Schema::dropIfExists('servicios');
        Schema::dropIfExists('empleados');
        Schema::dropIfExists('clientes');
    }
};
