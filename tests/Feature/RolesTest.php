<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de autorización por rol.
 */
class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cliente_no_accede_al_panel_de_empleado(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CLIENTE]);

        $this->actingAs($cliente)
            ->get('/empleado/dashboard')
            ->assertRedirect(route('cliente.dashboard'))
            ->assertSessionHas('error');
    }

    public function test_empleado_no_accede_al_panel_de_administrador(): void
    {
        $empleado = User::factory()->create(['role' => User::ROLE_EMPLEADO]);

        $this->actingAs($empleado)
            ->get('/administrador/dashboard')
            ->assertRedirect(route('empleado.dashboard'));
    }
}
