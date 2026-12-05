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
     * Cuentas principales (alias de Gmail: todos los códigos OTP
     * llegan a la bandeja de mercadonova085@gmail.com).
     */
    
    //'mercadonova085+cliente@gmail.com'  --cnt= hMMmhGEPuuXpjv4
    private const EMAIL_ADMIN    = 'mercadonova085+admin@gmail.com';
    private const EMAIL_GERENTE  = 'mercadonova085+gerente@gmail.com';
    private const EMAIL_EMPLEADO = 'mercadonova085+empleado@gmail.com';

    public function run(): void
    {
        // Administrador (si existe con un correo anterior, se migra)
        $this->guardarUsuario(
            ['admin@mercadonova.mx', 'mercadonova085+admin@gmail.com'],
            self::EMAIL_ADMIN,
            [
                'name' => 'Admin Mercado Nova',
                'role' => User::ROLE_ADMINISTRADOR,
                'phone' => '9611000000',
                'password' => Hash::make('nimda'),
            ]
        );

        // Gerente principal
        $this->guardarUsuario(
            ['gerente1@mercadonova.mx', 'mercadonova085+gerente@gmail.com'],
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

        // Seis vendedores (rol empleado). El vendedor 1 usa el correo principal.
        $vendedores = [];

        for ($i = 1; $i <= 6; $i++) {
            $esPrincipal = $i === 1;

            $vendedores[] = $this->guardarUsuario(
                $esPrincipal
                    ? ['vendedor1@mercadonova.mx', 'mercadonova085+empleado@gmail.com']
                    : [],
                $esPrincipal ? self::EMAIL_EMPLEADO : "vendedor{$i}@mercadonova.mx",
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

        // Catálogo: solo estos productos, todos del Vendedor 1.
        $catalogo = [
            ['Café artesanal', 'Café de altura de Chiapas.', 180, 'Café'],
            ['Miel natural', 'Miel natural artesanal de Chiapas.', 120, 'Miel'],
            ['Chocolate artesanal', 'Chocolate artesanal elaborado en Chiapas.', 95, 'Cacao'],
            // Productos nuevos
            ['Figura de barro', 'Figura de barro pintada a mano por artesanos de Chiapas.', 220, 'Artesanías'],
            ['Collar de ámbar', 'Collar artesanal con ámbar de Chiapas.', 350, 'Accesorios'],
        ];

        $vendedorPrincipal = $vendedores[0];
        $idsDelCatalogo = [];

        foreach ($catalogo as [$nombre, $descripcion, $precio, $categoriaNombre]) {
            $producto = Producto::firstOrCreate(
                [
                    'nombre' => $nombre,
                    'usuario_id' => $vendedorPrincipal->id,
                ],
                [
                    'descripcion' => $descripcion,
                    'precio' => $precio,
                    'existencia' => 20,
                ]
            );

            $idsDelCatalogo[] = $producto->id;

            $categoria = Categoria::where('nombre', $categoriaNombre)->first();

            if ($categoria) {
                $producto->categorias()->syncWithoutDetaching([$categoria->id]);
            }
        }

        // Elimina todos los demás productos (copias por vendedor, demostración, etc.).
        // Los que ya tienen ventas NO se borran: la base lo impide y se perdería
        // el historial de compras.
        $sobrantes = Producto::whereNotIn('id', $idsDelCatalogo)
            ->doesntHave('ventas')
            ->get();

        foreach ($sobrantes as $sobrante) {
            $sobrante->delete(); // imágenes y categorías se borran en cascada
        }

        $conVentas = Producto::whereNotIn('id', $idsDelCatalogo)->count();

        $this->command?->info(
            'Productos eliminados: ' . $sobrantes->count()
            . '. Conservados por tener ventas: ' . $conVentas . '.'
        );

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