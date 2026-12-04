<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Correos reales de las cuentas principales.
     * Aquí llegan los códigos OTP cuando MAIL_MAILER=smtp.
     */
    private const EMAIL_ADMIN    = 'mercadonova085+admin@gmail.com';
    private const EMAIL_GERENTE  = 'mercadonova085+gerente@gmail.com';
    private const EMAIL_EMPLEADO = 'mercadonova085+empelado@gmail.com';
    //'mercadonova085+cliente@gmail.com'  --cnt= hMMmhGEPuuXpjv4
    public function run(): void
    {
        // Administrador
        $this->guardarUsuario(
            ['admin@mercadonova.mx'], // correo anterior (se migra si existe)
            self::EMAIL_ADMIN,
            [
                'name' => 'Admin Mercado Nova',
                'role' => User::ROLE_ADMINISTRADOR,
                'phone' => '9611000000',
                'password' => Hash::make('nimda'),
            ]
        );

        // Gerente principal (correo real)
        $this->guardarUsuario(
            ['gerente1@mercadonova.mx'],
            self::EMAIL_GERENTE,
            [
                'name' => 'Laura Gerente',
                'role' => User::ROLE_GERENTE,
                'phone' => '9611000001',
                'password' => Hash::make('Password123'),
            ]
        );

        // Segundo gerente de demostración
        $this->guardarUsuario(
            [],
            'gerente2@mercadonova.mx',
            [
                'name' => 'Miguel Gerente',
                'role' => User::ROLE_GERENTE,
                'phone' => '9611000002',
                'password' => Hash::make('Password123'),
            ]
        );

        // Seis vendedores (rol empleado). El vendedor 1 usa el correo real.
        $vendedores = [];

        for ($i = 1; $i <= 6; $i++) {
            $esReal = $i === 1;

            $vendedores[] = $this->guardarUsuario(
                $esReal ? ['vendedor1@mercadonova.mx'] : [],
                $esReal ? self::EMAIL_EMPLEADO : "vendedor{$i}@mercadonova.mx",
                [
                    'name' => "Vendedor {$i}",
                    'role' => User::ROLE_EMPLEADO,
                    'phone' => '96110000' . (10 + $i),
                    'password' => Hash::make('Password123'),
                ]
            );
        }

        // Diez clientes de demostración
        for ($i = 1; $i <= 10; $i++) {
            $this->guardarUsuario(
                [],
                "cliente{$i}@mercadonova.mx",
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

    /**
     * Crea o actualiza un usuario por su correo.
     * Si todavía existe con un correo anterior, conserva la misma fila
     * (mismo id, productos y ventas) y solo le cambia el correo.
     * Es seguro ejecutarlo varias veces.
     */
    private function guardarUsuario(array $emailsAnteriores, string $email, array $datos): User
    {
        $user = User::where('email', $email)->first();

        if (!$user && $emailsAnteriores) {
            $user = User::whereIn('email', $emailsAnteriores)->first();
        }

        $user ??= new User();

        $user->forceFill(array_merge($datos, ['email' => $email]))->save();

        return $user;
    }
}