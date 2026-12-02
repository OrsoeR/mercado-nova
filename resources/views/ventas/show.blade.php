@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Detalle de venta #{{ $venta->id }}</h1>
            <p class="text-muted">Información del registro de venta.</p>
        </div>

        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
            Volver a ventas
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <dl class="row mb-0">

                <dt class="col-sm-3">Número de venta</dt>
                <dd class="col-sm-9">#{{ $venta->id }}</dd>

                <dt class="col-sm-3">Producto</dt>
                <dd class="col-sm-9">
                    {{ $venta->producto->nombre ?? 'No disponible' }}
                </dd>

                <dt class="col-sm-3">Cliente</dt>
                <dd class="col-sm-9">
                    {{ $venta->cliente->name ?? 'No disponible' }}
                </dd>

                <dt class="col-sm-3">Vendedor</dt>
                <dd class="col-sm-9">
                    {{ $venta->vendedor->name ?? 'No disponible' }}
                </dd>

                <dt class="col-sm-3">Fecha de venta</dt>
                <dd class="col-sm-9">
                    {{ $venta->fecha?->format('d/m/Y') }}
                </dd>

                <dt class="col-sm-3">Total</dt>
                <dd class="col-sm-9">
                    <strong>
                        ${{ number_format((float) $venta->total, 2) }}
                    </strong>
                </dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">
                    @if ($venta->estado === 'validada')
                        <span class="badge bg-success">
                            Venta validada
                        </span>
                    @else
                        <span class="badge bg-warning text-dark">
                            Pendiente de validación
                        </span>
                    @endif
                </dd>

                @if ($venta->estado === 'validada')
                    <dt class="col-sm-3">Fecha de validación</dt>
                    <dd class="col-sm-9">
                        {{ $venta->validada_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </dd>

                    <dt class="col-sm-3">Validada por</dt>
                    <dd class="col-sm-9">
                        {{ $venta->gerenteValidador->name ?? 'No disponible' }}
                    </dd>
                @endif

            </dl>

            <hr>


            <hr>

            <h4>Comprobante de pago</h4>

            @if ($venta->comprobante)
                <p class="text-success">
                    Comprobante registrado:
                    {{ $venta->comprobante->nombre_original }}
                </p>

                @can('verComprobante', $venta)
                    <a href="{{ route('ventas.comprobante.download', $venta) }}"
                       class="btn btn-primary">
                        Descargar comprobante
                    </a>
                @endcan
            @else
                <p class="text-muted">Todavía no se ha cargado un comprobante.</p>
            @endif

            @can('subirComprobante', $venta)
                <form action="{{ route('ventas.comprobante.store', $venta) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="mt-3">
                    @csrf

                    <div class="mb-3">
                        <label for="comprobante" class="form-label">
                            Seleccionar comprobante (PDF, JPG, JPEG o PNG; máximo 5 MB)
                        </label>

                        <input type="file"
                               name="comprobante"
                               id="comprobante"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png"
                               required>

                        @error('comprobante')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        Subir comprobante
                    </button>
                </form>
            @endcan

            @can('validar', $venta)
                @if ($venta->estado === 'pendiente')
                    <form action="{{ route('ventas.validar', $venta) }}"
                          method="POST"
                          onsubmit="return confirm('¿Confirmas la validación de esta venta?')">
                        @csrf

                        <button type="submit" class="btn btn-success">
                            Validar venta
                        </button>
                    </form>
                @endif
            @endcan

        </div>
    </div>

</div>
@endsection
