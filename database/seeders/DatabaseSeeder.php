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
    public const EMAIL_ADMIN    = 'mercadonova085+admin@gmail.com';
    public const EMAIL_GERENTE  = 'mercadonova085+gerente@gmail.com';
    public const EMAIL_EMPLEADO = 'mercadonova085+empleado@gmail.com';

    private const TELEFONO = '9611000000';

    public function run(): void
    {
        // Administrador
        $this->guardarUsuario(
            ['admin@mercadonova.mx', 'L23270090@tuxtla.tecnm.mx'],
            self::EMAIL_ADMIN,
            [
                'name' => 'admin1',
                'role' => User::ROLE_ADMINISTRADOR,
                'phone' => self::TELEFONO,
                'password' => Hash::make('nimda'),
            ]
        );

        // Gerente
        $this->guardarUsuario(
            ['gerente1@mercadonova.mx', 'Joanorsoeruizalvarez@gmail.com'],
            self::EMAIL_GERENTE,
            [
                'name' => 'gerente1',
                'role' => User::ROLE_GERENTE,
                'phone' => self::TELEFONO,
                'password' => Hash::make('Password123'),
            ]
        );

        // Empleado (vendedor)
        $vendedor = $this->guardarUsuario(
            [
                'vendedor1@mercadonova.mx',
                'mercadonova085+empelado@gmail.com',
                'danielhorabatresveces@gmail.com',
            ],
            self::EMAIL_EMPLEADO,
            [
                'name' => 'vendedor1',
                'role' => User::ROLE_EMPLEADO,
                'phone' => self::TELEFONO,
                'password' => Hash::make('Password123'),
            ]
        );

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

        // Catálogo: solo estos productos, todos del empleado.
        $catalogo = [
            ['Café artesanal', 'Café de altura de Chiapas.', 180, 'Café'],
            ['Miel natural', 'Miel natural artesanal de Chiapas.', 120, 'Miel'],
            ['Chocolate artesanal', 'Chocolate artesanal elaborado en Chiapas.', 95, 'Cacao'],
            ['Figura de barro', 'Figura de barro pintada a mano por artesanos de Chiapas.', 220, 'Artesanías'],
            ['Collar de ámbar', 'Collar artesanal con ámbar de Chiapas.', 350, 'Accesorios'],
        ];

        $idsDelCatalogo = [];

        foreach ($catalogo as [$nombre, $descripcion, $precio, $categoriaNombre]) {
            $producto = Producto::firstOrCreate(
                [
                    'nombre' => $nombre,
                    'usuario_id' => $vendedor->id,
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

        // Elimina los demás productos. Los que ya tienen ventas NO se borran:
        // la base lo impide y se perdería el historial de compras.
        $sobrantes = Producto::whereNotIn('id', $idsDelCatalogo)
            ->doesntHave('ventas')
            ->get();

        foreach ($sobrantes as $sobrante) {
            $sobrante->delete(); // imágenes y categorías se borran en cascada
        }

        $productosConVentas = Producto::whereNotIn('id', $idsDelCatalogo)->count();

        $this->command?->info(
            'Productos eliminados: ' . $sobrantes->count()
            . ". Conservados por tener ventas: {$productosConVentas}."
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