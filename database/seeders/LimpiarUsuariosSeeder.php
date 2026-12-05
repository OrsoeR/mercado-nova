<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * LIMPIEZA ÚNICA. Borra todos los usuarios excepto las 3 cuentas principales.
 *
 * También borra, sin posibilidad de recuperarlos:
 *  - las ventas (y sus comprobantes de pago) donde participen esos usuarios,
 *  - los productos de esos usuarios (con sus imágenes y categorías).
 *
 * Se ejecuta a mano, solo cuando se necesite:
 *   php artisan db:seed --class=LimpiarUsuariosSeeder
 */
class LimpiarUsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $conservar = [
            DatabaseSeeder::EMAIL_ADMIN,
            DatabaseSeeder::EMAIL_GERENTE,
            DatabaseSeeder::EMAIL_EMPLEADO,
        ];

        $ids = User::whereNotIn('email', $conservar)->pluck('id');

        if ($ids->isEmpty()) {
            $this->command?->info('No hay usuarios que eliminar.');

            return;
        }

        DB::transaction(function () use ($ids) {
            $productosIds = Producto::whereIn('usuario_id', $ids)->pluck('id');

            // Primero las ventas (la base no deja borrar usuarios ni productos con ventas).
            $ventas = Venta::whereIn('cliente_id', $ids)
                ->orWhereIn('vendedor_id', $ids)
                ->orWhereIn('producto_id', $productosIds)
                ->delete();

            // Al borrar el usuario se borran en cascada sus productos y códigos OTP.
            $usuarios = User::whereIn('id', $ids)->delete();

            $this->command?->info("Usuarios eliminados: {$usuarios}. Ventas eliminadas: {$ventas}.");
        });
    }
}
