<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Models\Inventario;
use App\Models\Orden;
use App\Models\Servicio;
use Tests\TestCase;

class OrdenesTest extends TestCase
{
    // Cliente 1: 10 % de descuento. Inventario 1: camisa de L 350.00, quedan 24. Inventario 4: camiseta de L 240.50, quedan 30.
    private function orden(array $lineas, array $otros = []): array
    {
        return $otros + ['cliente_id' => 1, 'empleado_id' => 1, 'fecha' => now()->toDateString(), 'lineas' => $lineas];
    }

    public function test_calcula_el_total_y_descuenta_del_inventario(): void
    {
        $this->comoAdmin()->get('/ordenes/create')->assertOk()->assertSee('Camisa polo');
        $this->post('/ordenes', $this->orden([
            ['inventario_id' => 1, 'cantidad' => 2, 'servicios' => [1, 2], 'precio' => 1],
            ['inventario_id' => 4, 'cantidad' => 3],
        ]))->assertSessionHasNoErrors();

        // 2 × (350 + 60 + 45) + 3 × 240.50 = 1631.50, menos 10 %
        $orden = Orden::sole();
        $this->assertSame('1631.50', $orden->subtotal);
        $this->assertSame('1468.35', $orden->total);
        $this->assertSame(22, Inventario::find(1)->cantidad);
        $this->assertSame(27, Inventario::find(4)->cantidad);

        $this->get("/ordenes/{$orden->id}")->assertOk()->assertSee('1,468.35')->assertSee('Bordado');
        $this->get('/ordenes?busca=laura')->assertSee("#{$orden->id}");
        $this->get('/')->assertSee('1,468.35');
    }

    public function test_no_vende_mas_de_lo_que_hay(): void
    {
        $this->comoAdmin()->post('/ordenes', $this->orden([
            ['inventario_id' => 1, 'cantidad' => 20],
            ['inventario_id' => 1, 'cantidad' => 5],
        ]))->assertSessionHasErrors('lineas');

        $this->assertDatabaseCount('ordenes', 0);
        $this->assertDatabaseCount('detalles', 0);
        $this->assertSame(24, Inventario::find(1)->cantidad);
    }

    public function test_anular_devuelve_los_articulos_una_sola_vez(): void
    {
        $this->comoAdmin()->post('/ordenes', $this->orden([['inventario_id' => 1, 'cantidad' => 4]]));
        $ruta = '/ordenes/'.Orden::sole()->id;
        $this->post("$ruta/anular")->assertRedirect($ruta);
        $this->post("$ruta/anular");

        $this->assertSame(24, Inventario::find(1)->cantidad);
        $this->get($ruta)->assertSee('Anulada');
        $this->get('/')->assertSee('L 0.00');
    }

    public function test_cambiar_un_precio_no_cambia_las_ordenes_hechas(): void
    {
        $this->comoAdmin()->post('/ordenes', $this->orden([['inventario_id' => 1, 'cantidad' => 1, 'servicios' => [1]]]));
        Articulo::find(1)->update(['precio' => 999]);
        Servicio::find(1)->update(['precio' => 999]);

        $this->get('/ordenes/'.Orden::sole()->id)->assertSee('350.00')->assertSee('60.00')->assertDontSee('999');
    }

    public function test_protege_lo_que_usa_una_orden(): void
    {
        $this->comoAdmin()->post('/ordenes', $this->orden([['inventario_id' => 1, 'cantidad' => 1, 'servicios' => [1]]]));

        foreach (['clientes/1', 'empleados/1', 'inventario/1', 'servicios/1', 'articulos/1', 'materiales/1'] as $ruta) {
            $this->delete("/$ruta")->assertSessionHas('error');
        }
        $this->put('/inventario/1', ['articulo_id' => 2, 'material_id' => 1, 'cantidad' => 5])->assertSessionHas('error');
        $this->put('/inventario/1', ['articulo_id' => 1, 'material_id' => 1, 'cantidad' => 50])->assertSessionHas('estado');
    }

    public function test_rechaza_ordenes_invalidas(): void
    {
        $this->comoAdmin()->post('/ordenes', $this->orden([]))->assertSessionHasErrors('lineas');
        $this->post('/ordenes', $this->orden([['inventario_id' => 1, 'cantidad' => 0]]))->assertSessionHasErrors('lineas.0.cantidad');
        $this->post('/ordenes', $this->orden([['inventario_id' => 99, 'cantidad' => 1]]))->assertSessionHasErrors('lineas.0.inventario_id');
        $this->post('/ordenes', $this->orden([['inventario_id' => 1, 'cantidad' => 1]], ['cliente_id' => 99]))->assertSessionHasErrors('cliente_id');
        $this->assertDatabaseCount('ordenes', 0);
    }
}
