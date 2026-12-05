<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas mínimas del pipeline de Integración Continua.
 */
class CicdBasicoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_principal_responde_correctamente(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_pagina_login_responde_correctamente(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_dashboard_requiere_autenticacion(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_incorrecto_muestra_error(): void
    {
        $response = $this->post('/login', [
            'email' => 'correo@incorrecto.com',
            'password' => 'incorrecto',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_registro_se_almacena_en_base_de_datos(): void
    {
        $this->post('/registro', [
            'name' => 'Cliente de Prueba',
            'email' => 'cliente.prueba@correo.com',
            'phone' => '9611234567',
            'password' => 'Secreta123',
            'password_confirmation' => 'Secreta123',
            'terms' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'cliente.prueba@correo.com',
            'role' => 'cliente',
        ]);
    }

    public function test_usuario_autenticado_puede_acceder(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CLIENTE]);

        // /dashboard redirige al panel que corresponde al rol.
        $this->actingAs($user)->get('/dashboard')->assertRedirect();

        $this->actingAs($user)
            ->get(route('cliente.dashboard'))
            ->assertStatus(200);
    }

    public function test_empleado_crea_producto_en_base_de_datos(): void
    {
        $empleado = User::factory()->create(['role' => User::ROLE_EMPLEADO]);

        $this->actingAs($empleado)
            ->post('/productos', [
                'nombre' => 'Teclado',
                'descripcion' => 'Teclado mecánico de prueba',
                'precio' => 500,
                'existencia' => 10,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Teclado',
            'usuario_id' => $empleado->id,
        ]);
    }
}