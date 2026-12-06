@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detalle del producto</h1>

        <a href="{{ auth()->user()->hasRole('cliente') ? route('catalogo.index') : route('productos.index') }}"
           class="btn btn-secondary">
            Volver
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <h2>{{ $producto->nombre }}</h2>

            @if ($producto->imagenes->isNotEmpty())
                <div class="mb-4">
                    <h4>Imágenes del producto</h4>

                    <div class="row g-3">
                        @foreach ($producto->imagenes->sortByDesc('principal') as $imagen)
                            <div class="col-md-4 col-sm-6">
                                <div class="card h-100">
                                    <img
                                        src="{{ asset('storage/' . $imagen->ruta) }}"
                                        alt="{{ $producto->nombre }}"
                                        class="img-fluid rounded"
                                        style="height:250px;width:100%;object-fit:contain;background:#f8f9fa;"
                                    >

                                    @if ($imagen->principal)
                                        <div class="card-body text-center">
                                            <span class="badge bg-success">Imagen principal</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="text-muted">Este producto no tiene imágenes.</p>
            @endif

            <hr>

            <p class="text-muted">{{ $producto->descripcion }}</p>

            <h3 class="text-primary">
                ${{ number_format((float) $producto->precio, 2) }}
            </h3>

            <p><strong>Existencias:</strong> {{ $producto->existencia }}</p>

            <p><strong>Vendedor:</strong> {{ $producto->usuario?->name ?? 'Sin vendedor' }}</p>

            <p><strong>Categorías:</strong></p>

            @forelse ($producto->categorias as $categoria)
                <span class="badge bg-secondary">{{ $categoria->nombre }}</span>
            @empty
                <span class="text-muted">Sin categorías asignadas.</span>
            @endforelse

            @if(auth()->user()->hasRole('cliente'))
                <hr>

                @if($producto->existencia > 0)
                    <form action="{{ route('carrito.agregar', $producto) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="cantidad" class="form-label">
                                Cantidad
                            </label>

                            <input
                                type="number"
                                id="cantidad"
                                name="cantidad"
                                min="1"
                                max="{{ $producto->existencia }}"
                                value="1"
                                class="form-control"
                                style="max-width:150px;"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-success">
                            🛒 Agregar al carrito
                        </button>

                        <a href="{{ route('carrito.index') }}" class="btn btn-outline-primary">
                            Ver carrito
                        </a>
                    </form>
                @else
                    <div class="alert alert-warning">
                        Este producto está agotado.
                    </div>
                @endif
            @endif

            @can('update', $producto)
                <div class="mt-4">
                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-primary">
                        Editar producto
                    </a>
                </div>
            @endcan

        </div>
    </div>
</div>
@endsection