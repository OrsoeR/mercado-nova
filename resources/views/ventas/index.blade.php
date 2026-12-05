@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Ventas</h1>
            <p class="text-muted">Consulta y administra las ventas registradas.</p>
        </div>

        @can('create', App\Models\Venta::class)
            <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                Registrar venta
            </a>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($ventas as $venta)
                            <tr>
                                <td>{{ $venta->id }}</td>

                                <td>
                                    {{ $venta->producto->nombre ?? 'Producto no disponible' }}
                                </td>

                                <td>
                                    {{ $venta->cliente->name ?? 'Cliente no disponible' }}
                                </td>

                                <td>
                                    {{ $venta->vendedor->name ?? 'Vendedor no disponible' }}
                                </td>

                                <td>
                                    {{ $venta->fecha?->format('d/m/Y') }}
                                </td>

                                <td>
                                    ${{ number_format((float) $venta->total, 2) }}
                                </td>

                                <td>
                                    @if ($venta->estado === 'validada')
                                        <span class="badge bg-success">
                                            Validada
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Pendiente
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">

                                        <a href="{{ route('ventas.show', $venta) }}"
                                           class="btn btn-sm btn-outline-info">
                                            Ver
                                        </a>

                                        @can('validar', $venta)
                                            @if ($venta->estado === 'pendiente')
                                                <form action="{{ route('ventas.validar', $venta) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('¿Confirmas la validación de esta venta?')">
                                                    @csrf

                                                    <button type="submit"
                                                            class="btn btn-sm btn-success">
                                                        Validar
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                        @can('update', $venta)
                                            @if ($venta->estado === 'pendiente')
                                                <a href="{{ route('ventas.edit', $venta) }}"
                                                   class="btn btn-sm btn-outline-warning">
                                                    Editar
                                                </a>
                                            @endif
                                        @endcan

                                        @can('delete', $venta)
                                            <form action="{{ route('ventas.destroy', $venta) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('¿Deseas eliminar esta venta?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-4">
                                    Todavía no hay ventas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $ventas->links() }}
        </div>
    </div>
</div>
@endsection
