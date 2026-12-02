<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador de demostración
        $admin = User::updateOrCreate(
            ['email' => 'admin@mercadonova.mx'],
            [
                'name' => 'Admin Mercado Nova',
                'role' => User::ROLE_ADMINISTRADOR,
                'phone' => '9611000000',
                'password' => Hash::make('nimda'),
            ]
        );

        // Gerentes
        $gerentes = [
            ['Laura Gerente', 'gerente1@mercadonova.mx', '9611000001'],
            ['Miguel Gerente', 'gerente2@mercadonova.mx', '9611000002'],
        ];

        foreach ($gerentes as [$nombre, $email, $telefono]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $nombre,
                    'role' => User::ROLE_GERENTE,
                    'phone' => $telefono,
                    'password' => Hash::make('Password123'),
                ]
            );
        }

        // Seis vendedores (rol empleado)
        $vendedores = [];

        for ($i = 1; $i <= 6; $i++) {
            $vendedores[] = User::updateOrCreate(
                ['email' => "vendedor{$i}@mercadonova.mx"],
                [
                    'name' => "Vendedor {$i}",
                    'role' => User::ROLE_EMPLEADO,
                    'phone' => '96110000' . (10 + $i),
                    'password' => Hash::make('Password123'),
                ]
            );
        }

        // Diez clientes
        for ($i = 1; $i <= 10; $i++) {
            User::updateOrCreate(
                ['email' => "cliente{$i}@mercadonova.mx"],
                [
                    'name' => "Cliente {$i}",
                    'role' => User::ROLE_CLIENTE,
                    'phone' => '96120000' . $i,
                    'password' => Hash::make('Password123'),
                ]
            );
        }

        // Categorías
        $categorias = [
            'Café',
            'Cacao',
            'Miel',
            'Artesanías',
            'Textiles',
            'Accesorios',
        ];

        foreach ($categorias as $nombreCategoria) {
            Categoria::firstOrCreate(
                ['nombre' => $nombreCategoria],
                ['descripcion' => "Productos de {$nombreCategoria} de Chiapas."]
            );
        }

        // Productos: mínimo tres por vendedor.
        $productosBase = [
            ['Café artesanal', 'Café de altura de Chiapas.', 180, 'Café'],
            ['Miel natural', 'Miel natural artesanal de Chiapas.', 120, 'Miel'],
            ['Chocolate artesanal', 'Chocolate artesanal elaborado en Chiapas.', 95, 'Cacao'],
        ];

        foreach ($vendedores as $vendedor) {
            foreach ($productosBase as [$nombre, $descripcion, $precio, $categoriaNombre]) {
                $producto = Producto::firstOrCreate(
                    [
                        'nombre' => $nombre . ' - ' . $vendedor->id,
                        'usuario_id' => $vendedor->id,
                    ],
                    [
                        'descripcion' => $descripcion,
                        'precio' => $precio,
                        'existencia' => 20,
                    ]
                );

                $categoria = Categoria::where('nombre', $categoriaNombre)->first();

                if ($categoria) {
                    $producto->categorias()->syncWithoutDetaching([$categoria->id]);
                }
            }
        }

        $this->command?->info('Mercado Nova: usuarios, categorías y productos preparados.');
    }
}