<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VentaValidacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrador_no_puede_modificar_una_venta_validada(): void
    {
        $admin = User::factory()->create([
            'role' => 'administrador',
        ]);

        $cliente = User::factory()->create([
            'role' => 'cliente',
        ]);

        $gerente = User::factory()->create([
            'role' => 'gerente',
        ]);

        $producto = Producto::create([
            'nombre' => 'Sombrero validado',
            'descripcion' => 'Producto para probar ventas validadas.',
            'precio' => 500.00,
            'existencia' => 4,
            'usuario_id' => $gerente->id,
        ]);

        $venta = Venta::create([
            'producto_id' => $producto->id,
            'cliente_id' => $cliente->id,
            'vendedor_id' => $gerente->id,
            'fecha' => now()->toDateString(),
            'total' => 500.00,
            'estado' => 'validada',
            'validada_at' => now(),
            'validada_por' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->put(route('ventas.update', $venta), [
                'fecha' => now()->addDay()->toDateString(),
            ])
            ->assertUnprocessable();

        $this->assertDatabaseHas('ventas', [
            'id' => $venta->id,
            'producto_id' => $producto->id,
            'estado' => 'validada',
            'total' => 500,
        ]);

        $this->assertSame($venta->fecha->toDateString(), $venta->fresh()->fecha->toDateString());
        $this->assertSame(4, $producto->fresh()->existencia);
    }

    public function test_no_se_puede_cambiar_una_venta_a_un_producto_sin_existencias(): void
    {
        $admin = User::factory()->create([
            'role' => 'administrador',
        ]);

        $cliente = User::factory()->create([
            'role' => 'cliente',
        ]);

        $gerente = User::factory()->create([
            'role' => 'gerente',
        ]);

        $productoAnterior = Producto::create([
            'nombre' => 'Producto original',
            'descripcion' => 'Producto asociado a la venta.',
            'precio' => 300.00,
            'existencia' => 3,
            'usuario_id' => $gerente->id,
        ]);

        $productoAgotado = Producto::create([
            'nombre' => 'Producto agotado',
            'descripcion' => 'Producto sin existencias.',
            'precio' => 600.00,
            'existencia' => 0,
            'usuario_id' => $gerente->id,
        ]);

        $venta = Venta::create([
            'producto_id' => $productoAnterior->id,
            'cliente_id' => $cliente->id,
            'vendedor_id' => $gerente->id,
            'fecha' => now()->toDateString(),
            'total' => 300.00,
            'estado' => 'pendiente',
        ]);

        $this->actingAs($admin)
            ->put(route('ventas.update', $venta), [
                'producto_id' => $productoAgotado->id,
            ])
            ->assertUnprocessable();

        $this->assertDatabaseHas('ventas', [
            'id' => $venta->id,
            'producto_id' => $productoAnterior->id,
            'total' => '300.00',
            'estado' => 'pendiente',
        ]);

        $this->assertSame(3, $productoAnterior->fresh()->existencia);
        $this->assertSame(0, $productoAgotado->fresh()->existencia);
    }
}

