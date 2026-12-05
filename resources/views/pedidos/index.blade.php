@extends('layouts.app')

@section('title', 'Mis pedidos | Mercado Nova')

@section('content')
<div class="container py-4">

    <h1>📦 Mis pedidos</h1>
    <p class="text-muted">Consulta tus compras registradas.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Producto</th>
                    <th>Vendedor</th>
                    <th>Fecha</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse($ventas as $venta)
                    <tr>
                        <td>#{{ $venta->id }}</td>
                        <td>{{ $venta->producto?->nombre ?? 'Producto eliminado' }}</td>
                        <td>{{ $venta->vendedor?->name ?? 'Sin vendedor' }}</td>
                        <td>{{ $venta->fecha }}</td>
                        <td>${{ number_format((float)$venta->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Todavía no tienes compras registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $ventas->links() }}

    <div class="mt-4">
        <a href="{{ route('catalogo.index') }}" class="btn btn-primary">
            Ir al catálogo
        </a>

        <a href="{{ route('cliente.dashboard') }}" class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

</div>
@endsection
