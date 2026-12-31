<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Models\Inventario;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ModulosTest extends TestCase
{
    private const DIRECCION = ['calle' => '1', 'colonia' => 'Centro', 'ciudad' => 'Tela', 'departamento' => 'Atlántida'];

    public static function modulos(): array
    {
        return [
            'clientes' => ['clientes', 'clientes', ['identidad' => '0001', 'nombre' => 'Nuevo Uno', 'telefono' => '1', 'descuento' => 5] + self::DIRECCION, 'nombre'],
            'empleados' => ['empleados', 'empleados', ['nombre' => 'Nuevo Uno', 'apellido' => 'Dos', 'telefono' => '1'] + self::DIRECCION, 'nombre'],
            'articulos' => ['articulos', 'articulos', ['nombre' => 'Nuevo Uno', 'precio' => '99.90'], 'nombre'],
            'materiales' => ['materiales', 'materiales', ['descripcion' => 'Nuevo Uno'], 'descripcion'],
            'servicios' => ['servicios', 'servicios', ['tipo' => 'Nuevo Uno', 'descripcion' => 'x', 'precio' => '10'], 'tipo'],
        ];
    }

    #[DataProvider('modulos')]
    public function test_crea_busca_edita_y_borra(string $ruta, string $tabla, array $datos, string $campo): void
    {
        $this->comoAdmin()->get("/$ruta/create")->assertOk();
        $this->post("/$ruta", $datos)->assertRedirect("/$ruta")->assertSessionHasNoErrors();
        $id = DB::table($tabla)->where($campo, 'Nuevo Uno')->value('id');

        $this->get("/$ruta?busca=nuevo")->assertOk()->assertSee('Nuevo Uno');
        $this->get("/$ruta?busca=zzzz")->assertOk()->assertDontSee('Nuevo Uno')->assertSee('No hay resultados');

        $this->get("/$ruta/$id/edit")->assertOk()->assertSee('Nuevo Uno');
        $this->put("/$ruta/$id", [$campo => 'Cambiado'] + $datos)->assertRedirect("/$ruta")->assertSessionHasNoErrors();
        $this->assertDatabaseHas($tabla, ['id' => $id, $campo => 'Cambiado']);

        $this->delete("/$ruta/$id")->assertSessionHas('estado');
        $this->assertDatabaseMissing($tabla, ['id' => $id]);
    }

    #[DataProvider('modulos')]
    public function test_no_acepta_datos_vacios(string $ruta, string $tabla, array $datos, string $campo): void
    {
        $this->comoAdmin()->post("/$ruta", [])->assertSessionHasErrors($campo);
    }

    public function test_guarda_reemplaza_y_borra_la_foto(): void
    {
        Storage::fake('public');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $datos = ['nombre' => 'Con foto', 'precio' => '10'];

        $this->comoAdmin()->post('/articulos', $datos + ['foto' => UploadedFile::fake()->createWithContent('a.png', $png)])->assertSessionHasNoErrors();
        $articulo = Articulo::firstWhere('nombre', 'Con foto');
        $primera = $articulo->foto;
        Storage::disk('public')->assertExists($primera);

        $this->put("/articulos/{$articulo->id}", $datos);
        $this->assertSame($primera, $articulo->fresh()->foto);

        $this->put("/articulos/{$articulo->id}", $datos + ['foto' => UploadedFile::fake()->createWithContent('b.png', $png)]);
        Storage::disk('public')->assertMissing($primera);
        $segunda = $articulo->fresh()->foto;

        $this->delete("/articulos/{$articulo->id}");
        Storage::disk('public')->assertMissing($segunda);
    }

    public function test_rechaza_un_archivo_que_no_es_imagen(): void
    {
        // Archivo real: los de prueba de Laravel no revisan el contenido
        $archivo = new UploadedFile(__FILE__, 'foto.jpg', 'image/jpeg', null, true);

        $this->comoAdmin()->post('/articulos', ['nombre' => 'Malo', 'precio' => 1, 'foto' => $archivo])->assertSessionHasErrors('foto');
        $this->assertDatabaseMissing('articulos', ['nombre' => 'Malo']);
    }

    public function test_inventario(): void
    {
        $articulo = Articulo::create(['nombre' => 'Gorra', 'precio' => 100]);
        $datos = ['articulo_id' => $articulo->id, 'material_id' => 1, 'cantidad' => 7];

        $this->comoAdmin()->post('/inventario', $datos)->assertSessionHasNoErrors();
        $this->post('/inventario', $datos)->assertSessionHasErrors('material_id');
        $this->get('/inventario?busca=gorra')->assertSee('Gorra')->assertDontSee('Camisa polo');

        $registro = Inventario::firstWhere('articulo_id', $articulo->id);
        $this->get("/inventario/{$registro->id}/edit")->assertOk();
        $this->put("/inventario/{$registro->id}", ['cantidad' => 9] + $datos)->assertSessionHasNoErrors();
        $this->assertSame(9, $registro->fresh()->cantidad);

        $this->delete("/articulos/{$articulo->id}")->assertSessionHas('error');
        $this->delete("/inventario/{$registro->id}")->assertSessionHas('estado');
        $this->delete("/articulos/{$articulo->id}")->assertSessionHas('estado');
    }
}
