<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained();
            $table->foreignId('empleado_id')->constrained();
            $table->date('fecha');
            $table->decimal('subtotal', 12, 2);
            $table->unsignedTinyInteger('descuento')->default(0);
            $table->decimal('total', 12, 2);
            $table->boolean('anulada')->default(false);
            $table->timestamps();
        });
        Schema::create('detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('ordenes')->cascadeOnDelete();
            $table->foreignId('inventario_id')->constrained();
            $table->unsignedInteger('cantidad');
            $table->decimal('precio', 10, 2);
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });
        Schema::create('detalle_servicio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detalle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('servicio_id')->constrained();
            $table->decimal('precio', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_servicio');
        Schema::dropIfExists('detalles');
        Schema::dropIfExists('ordenes');
    }
};
