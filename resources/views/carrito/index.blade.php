@extends('layouts.app')

@section('title', 'Mi carrito | Mercado Nova')

@section('content')
<div class="container py-4">

    <h1>🛒 Mi carrito</h1>
    <p class="text-muted">Revisa tus productos antes de confirmar tu compra.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(empty($carrito))
        <div class="card p-4">
            <p>Tu carrito está vacío.</p>
            <a href="{{ route('catalogo.index') }}" class="btn btn-primary">
                Ir al catálogo
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($carrito as $productoId => $cantidad)
                        @php
                            $producto = $productos->get($productoId);
                        @endphp

                        @if($producto)
                            <tr>
                                <td>{{ $producto->nombre }}</td>

                                <td>
                                    ${{ number_format((float)$producto->precio, 2) }}
                                </td>

                                <td>
                                    <form
                                        action="{{ route('carrito.actualizar', $producto) }}"
                                        method="POST"
                                        class="d-flex gap-2"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="number"
                                            name="cantidad"
                                            value="{{ $cantidad }}"
                                            min="1"
                                            max="{{ $producto->existencia }}"
                                            class="form-control"
                                            style="width:90px;"
                                            required
                                        >

                                        <button class="btn btn-sm btn-outline-primary">
                                            Actualizar
                                        </button>
                                    </form>
                                </td>

                                <td>
                                    ${{ number_format((float)$producto->precio * (int)$cantidad, 2) }}
                                </td>

                                <td>
                                    <form
                                        action="{{ route('carrito.eliminar', $producto) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card p-3 mt-3">
            <h3>Total: ${{ number_format((float)$total, 2) }}</h3>

            <form action="{{ route('carrito.checkout') }}" method="POST">
                @csrf

                <button
                    class="btn btn-success btn-lg"
                    onclick="return confirm('¿Confirmar tu compra?')"
                >
                    Confirmar compra
                </button>
            </form>
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('catalogo.index') }}" class="btn btn-secondary">
            Seguir comprando
        </a>

        <a href="{{ route('cliente.dashboard') }}" class="btn btn-outline-secondary">
            Volver al panel
        </a>
    </div>

</div>
@endsection
