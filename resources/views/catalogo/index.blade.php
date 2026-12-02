@extends('layouts.app')

@section('title', 'Catálogo | Mercado Nova')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h1>🛍️ Catálogo Mercado Nova</h1>
        <p class="text-muted">
            Descubre café, cacao, miel y artesanías de Chiapas.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        @forelse ($productos as $producto)
            @php
                $imagenPrincipal = $producto->imagenes->firstWhere('principal', true)
                    ?? $producto->imagenes->first();
            @endphp

            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 shadow-sm">

                    @if ($imagenPrincipal)
                        <img
                            src="{{ asset('storage/' . $imagenPrincipal->ruta) }}"
                            class="card-img-top"
                            alt="{{ $producto->nombre }}"
                            style="height:220px; object-fit:contain; background:#f8f9fa;"
                        >
                    @else
                        <div
                            class="d-flex align-items-center justify-content-center bg-light"
                            style="height:220px;"
                        >
                            <span class="text-muted">Sin imagen</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            {{ $producto->nombre }}
                        </h5>

                        <p class="text-muted small">
                            {{ \Illuminate\Support\Str::limit($producto->descripcion, 100) }}
                        </p>

                        <div class="mb-2">
                            @foreach ($producto->categorias as $categoria)
                                <span class="badge bg-secondary">
                                    {{ $categoria->nombre }}
                                </span>
                            @endforeach
                        </div>

                        <h4 class="text-primary">
                            ${{ number_format((float) $producto->precio, 2) }}
                        </h4>

                        <p class="small text-muted">
                            {{ $producto->existencia }} disponibles
                        </p>

                        <a
                            href="{{ route('productos.show', $producto) }}"
                            class="btn btn-outline-primary mt-auto"
                        >
                            Ver producto
                        </a>

                    </div>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Actualmente no hay productos disponibles.
                </div>
            </div>
        @endforelse

    </div>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>

    <div class="mt-4">
        <a href="{{ route('cliente.dashboard') }}" class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

</div>
@endsection
