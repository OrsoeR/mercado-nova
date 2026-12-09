<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de creación y validación de categorías.
 */
class CategoriasTest extends TestCase
{
    use RefreshDatabase;

    public function test_gerente_crea_categoria_en_base_de_datos(): void
    {
        $gerente = User::factory()->create(['role' => User::ROLE_GERENTE]);

        $this->actingAs($gerente)
            ->post('/categorias', [
                'nombre' => 'Artesanías',
                'descripcion' => 'Productos hechos a mano.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('categorias.index'));

        $this->assertDatabaseHas('categorias', ['nombre' => 'Artesanías']);
    }

    public function test_no_se_permite_categoria_con_nombre_repetido(): void

    {
        $gerente = User::factory()->create(['role' => User::ROLE_GERENTE]);

        Categoria::create([
            'nombre' => 'Artesanías',
            'descripcion' => 'Categoría existente.',
        ]);

        $this->actingAs($gerente)
            ->post('/categorias', ['nombre' => 'Artesanías'])
            ->assertSessionHasErrors('nombre');

        $this->assertDatabaseCount('categorias', 1);
    }
}
