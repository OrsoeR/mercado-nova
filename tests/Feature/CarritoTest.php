<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del carrito de compras del cliente.
 */
class CarritoTest extends TestCase
{
    use RefreshDatabase;

    private function crearProducto(int $existencia): Producto
    {
        $vendedor = User::factory()->create(['role' => User::ROLE_EMPLEADO]);

        return Producto::create([
            'nombre' => 'Sombrero de prueba',
            'descripcion' => 'Producto para probar el carrito.',
            'precio' => 250.00,
            'existencia' => $existencia,
            'usuario_id' => $vendedor->id,
        ]);
    }

    public function test_invitado_no_puede_ver_el_carrito(): void
    {
        $this->get('/carrito')->assertRedirect('/login');

    }

    public function test_cliente_agrega_producto_al_carrito(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CLIENTE]);
        $producto = $this->crearProducto(10);

        $this->actingAs($cliente)
            ->post(route('carrito.agregar', $producto), ['cantidad' => 2])
            ->assertRedirect(route('carrito.index'))
            ->assertSessionHas('carrito', [$producto->id => 2]);
    }
}