<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AccesoTest extends TestCase
{
    private const NUEVO = [
        'name' => 'Rosa', 'last_name' => 'Prueba', 'username' => 'rosa', 'type_user' => 'Register',
        'email' => 'rosa@example.com', 'password' => 'secreto123', 'password_confirmation' => 'secreto123',
    ];

    public function test_pide_iniciar_sesion_en_todos_los_modulos(): void
    {
        foreach (['/', '/clientes', '/empleados', '/articulos', '/materiales', '/servicios', '/inventario', '/ordenes', '/usuarios'] as $ruta) {
            $this->get($ruta)->assertRedirect('/login');
        }
    }

    public function test_entra_con_correo_o_usuario(): void
    {
        foreach (['demo', 'demo@example.com'] as $login) {
            $this->post('/login', ['login' => $login, 'password' => 'demo1234'])->assertRedirect('/');
            $this->assertAuthenticated();
            $this->post('/salir')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_bloquea_despues_de_cinco_intentos(): void
    {
        foreach (range(1, 5) as $_) {
            $this->post('/login', ['login' => 'demo', 'password' => 'mala'])->assertSessionHasErrors('login');
        }

        $this->post('/login', ['login' => 'demo', 'password' => 'demo1234'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_nadie_se_registra_por_su_cuenta(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/usuarios', self::NUEVO)->assertRedirect('/login');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_solo_el_administrador_maneja_usuarios(): void
    {
        $this->comoAdmin()->post('/usuarios', self::NUEVO)->assertRedirect('/usuarios');
        $rosa = User::firstWhere('username', 'rosa');
        $this->assertNotSame('secreto123', $rosa->password);

        $this->actingAs($rosa)->get('/clientes')->assertOk()->assertDontSee('Usuarios');
        $this->get('/usuarios')->assertForbidden();
        $this->put("/usuarios/{$rosa->id}", ['type_user' => 'Admin'] + self::NUEVO)->assertForbidden();
        $this->assertFalse($rosa->fresh()->esAdmin());
    }

    public function test_el_administrador_no_se_puede_quitar_el_acceso(): void
    {
        $admin = User::first();
        $datos = ['name' => 'Demo', 'last_name' => 'Demo', 'username' => 'demo', 'email' => 'demo@example.com'];

        $this->comoAdmin()->delete("/usuarios/{$admin->id}")->assertSessionHas('error');
        $this->put("/usuarios/{$admin->id}", $datos + ['type_user' => 'Register'])->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->esAdmin());

        // Sin contraseña nueva se conserva la anterior
        $this->put("/usuarios/{$admin->id}", $datos + ['type_user' => 'Admin'])->assertSessionHas('estado');
        $this->assertSame($admin->password, $admin->fresh()->password);
    }

    public function test_crea_un_administrador_desde_la_consola(): void
    {
        $this->artisan('usuarios:admin')
            ->expectsQuestion('Nombre', 'Ana')->expectsQuestion('Apellido', 'Prueba')
            ->expectsQuestion('Usuario', 'ana')->expectsQuestion('Correo', 'ana@example.com')
            ->expectsQuestion('Contraseña (8 caracteres o más)', 'secreto123')
            ->assertSuccessful();

        $this->assertTrue(User::firstWhere('username', 'ana')->esAdmin());
    }
}
