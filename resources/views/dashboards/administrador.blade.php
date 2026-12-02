@extends('layouts.app')

@section('title', 'Panel de Administrador')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h1 class="fw-bold">Panel de Administrador</h1>
        <p class="text-muted">
            Bienvenido a Mercado Nova. Consulta las estadísticas y administra la tienda.
        </p>
    </div>

    {{-- Resumen general --}}
    <h4 class="mb-3">Resumen general</h4>

    <div class="row g-3 mb-5">

        @php
            $estadisticas = [
                ['Usuarios registrados', $totalUsuarios],
                ['Vendedores', $totalVendedores],
                ['Clientes', $totalClientes],
                ['Productos registrados', $totalProductos],
                ['Administradores', $totalAdministradores],
                ['Gerentes', $totalGerentes],
            ];
        @endphp

        @foreach ($estadisticas as $estadistica)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">{{ $estadistica[0] }}</h6>
                        <h2 class="fw-bold">{{ $estadistica[1] }}</h2>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Productos por categoría --}}
    <h4 class="mb-3">Productos por categoría</h4>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Total de productos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productosPorCategoria as $categoria)
                            <tr>
                                <td>{{ $categoria->nombre }}</td>
                                <td>{{ $categoria->productos_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No hay categorías registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Producto más vendido --}}
    <h4 class="mb-3">Producto más vendido</h4>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            @if ($productoMasVendido && $productoMasVendido->producto)
                <h5>{{ $productoMasVendido->producto->nombre }}</h5>
                <p class="text-muted mb-0">
                    Unidades vendidas:
                    <strong>{{ $productoMasVendido->total_ventas }}</strong>
                </p>
            @else
                <p class="text-muted mb-0">
                    Todavía no existen ventas validadas.
                </p>
            @endif
        </div>
    </div>

    {{-- Compradores frecuentes --}}
    <h4 class="mb-3">Compradores frecuentes por categoría</h4>

    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Cliente</th>
                            <th>Compras realizadas</th>
                            <th>Total gastado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($compradoresFrecuentes as $comprador)
                            <tr>
                                <td>{{ $comprador['categoria'] }}</td>
                                <td>
                                    {{ $comprador['cliente']->name ?? 'Sin compras registradas' }}
                                </td>
                                <td>{{ $comprador['total_compras'] }}</td>
                                <td>
                                    ${{ number_format($comprador['total_gastado'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No hay categorías disponibles.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <small class="text-muted">
                Se consideran únicamente las ventas validadas.
            </small>
        </div>
    </div>

    {{-- Accesos a los módulos --}}
    <h4 class="mb-3">Administración del sistema</h4>

    <div class="row g-3">

        @php
            $modulos = [
                ['Usuarios', 'Administra las cuentas y los roles.', 'usuarios.index'],
                ['Productos', 'Consulta y administra el catálogo.', 'productos.index'],
                ['Categorías', 'Consulta las categorías registradas.', 'categorias.index'],
                ['Ventas', 'Consulta los registros de ventas.', 'ventas.index'],
            ];
        @endphp

        @foreach ($modulos as $modulo)
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $modulo[0] }}</h5>
                        <p class="card-text text-muted">
                            {{ $modulo[1] }}
                        </p>
                        <a href="{{ route($modulo[2]) }}"
                           class="btn btn-primary mt-auto">
                            Ver {{ strtolower($modulo[0]) }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

</div>
@endsection
