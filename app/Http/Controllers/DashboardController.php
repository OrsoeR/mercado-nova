<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Redirige al usuario a su panel según su rol.
     */
    public function redirect(Request $request): RedirectResponse
    {
        return redirect()->route(
            $request->user()->dashboardRoute()
        );
    }

    /**
     * Panel del administrador con estadísticas comerciales.
     */
    public function administrador(): View
    {
        // 1. Total de usuarios.
        $totalUsuarios = User::count();

        // 2. Total de vendedores (rol empleado).
        $totalVendedores = User::where(
            'role',
            User::ROLE_EMPLEADO
        )->count();

        // 3. Total de clientes.
        $totalClientes = User::where(
            'role',
            User::ROLE_CLIENTE
        )->count();

        // 4. Productos registrados y cantidad por categoría.
        $totalProductos = Producto::count();

        $productosPorCategoria = Categoria::withCount('productos')
            ->orderBy('nombre')
            ->get();

        // 5. Producto más vendido (solo ventas validadas).
        $productoMasVendido = Venta::selectRaw(
            'producto_id, COUNT(*) as total_ventas'
        )
            ->where('estado', 'validada')
            ->groupBy('producto_id')
            ->with('producto')
            ->orderByDesc('total_ventas')
            ->first();

        // 6. Comprador más frecuente por categoría.
        $categoriasConVentas = Categoria::with([
            'productos.ventas' => function ($query) {
                $query->where('estado', 'validada')
                    ->with('cliente');
            }
        ])->orderBy('nombre')->get();

        $compradoresFrecuentes = $categoriasConVentas->map(
            function ($categoria) {
                $ventas = $categoria->productos
                    ->flatMap(fn ($producto) => $producto->ventas);

                $frecuencias = $ventas
                    ->filter(fn ($venta) => $venta->cliente !== null)
                    ->groupBy('cliente_id')
                    ->map(function ($ventasCliente) {
                        return [
                            'cliente' => $ventasCliente->first()->cliente,
                            'total_compras' => $ventasCliente->count(),
                            'total_gastado' => $ventasCliente->sum(
                                fn ($venta) => (float) $venta->total
                            ),
                        ];
                    });

                $principal = $frecuencias
                    ->sortByDesc('total_compras')
                    ->first();

                return [
                    'categoria' => $categoria->nombre,
                    'cliente' => $principal['cliente'] ?? null,
                    'total_compras' => $principal['total_compras'] ?? 0,
                    'total_gastado' => $principal['total_gastado'] ?? 0,
                ];
            }
        );

        // Estadísticas adicionales que ya tenía el panel.
        $totalEmpleados = $totalVendedores;

        $totalGerentes = User::where(
            'role',
            User::ROLE_GERENTE
        )->count();

        $totalAdministradores = User::where(
            'role',
            User::ROLE_ADMINISTRADOR
        )->count();

        return view('dashboards.administrador', compact(
            'totalUsuarios',
            'totalVendedores',
            'totalClientes',
            'totalProductos',
            'productosPorCategoria',
            'productoMasVendido',
            'compradoresFrecuentes',
            'totalEmpleados',
            'totalGerentes',
            'totalAdministradores'
        ));
    }

    /**
     * Panel del cliente.
     */
    public function cliente(): View
    {
        return view('dashboards.cliente');
    }

    /**
     * Panel del empleado.
     */
    public function empleado(): View
    {
        return view('dashboards.empleado', [
            'totalClientes' => User::where(
                'role',
                User::ROLE_CLIENTE
            )->count(),
        ]);
    }

    /**
     * Panel del gerente.
     */
    public function gerente(): View
    {
        return view('dashboards.gerente', [
            'totalUsuarios' => User::count(),
            'totalClientes' => User::where(
                'role',
                User::ROLE_CLIENTE
            )->count(),
            'totalEmpleados' => User::where(
                'role',
                User::ROLE_EMPLEADO
            )->count(),
            'totalGerentes' => User::where(
                'role',
                User::ROLE_GERENTE
            )->count(),
            'recientes' => User::latest()->take(5)->get(),
        ]);
    }
}
