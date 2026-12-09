
    public function test_no_se_puede_agregar_mas_que_la_existencia(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CLIENTE]);
        $producto = $this->crearProducto(3);

        $this->actingAs($cliente)
            ->post(route('carrito.agregar', $producto), ['cantidad' => 5])
            ->assertSessionHas('error')
            ->assertSessionMissing('carrito');
    }