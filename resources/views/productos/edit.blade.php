@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h1>Editar producto</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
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

    {{-- FORMULARIO DE EDICIÓN --}}
    <form
        action="{{ route('productos.update', $producto) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>

            <input
                id="nombre"
                name="nombre"
                type="text"
                class="form-control"
                maxlength="150"
                value="{{ old('nombre', $producto->nombre) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>

            <textarea
                id="descripcion"
                name="descripcion"
                class="form-control"
                rows="4"
                maxlength="2000"
                required
            >{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="precio" class="form-label">Precio</label>

                <input
                    id="precio"
                    name="precio"
                    type="number"
                    class="form-control"
                    step="0.01"
                    min="0.01"
                    max="99999999.99"
                    value="{{ old('precio', $producto->precio) }}"
                    required
                >
            </div>

            <div class="col-md-6 mb-3">
                <label for="existencia" class="form-label">Existencias</label>

                <input
                    id="existencia"
                    name="existencia"
                    type="number"
                    class="form-control"
                    min="0"
                    max="2147483647"
                    value="{{ old('existencia', $producto->existencia) }}"
                    required
                >
            </div>
        </div>

        <div class="mb-3">
            <label for="categorias" class="form-label">Categorías</label>

            <select
                id="categorias"
                name="categorias[]"
                class="form-select"
                multiple
            >
                @foreach ($categorias as $categoria)
                    <option
                        value="{{ $categoria->id }}"
                        @selected(in_array(
                            $categoria->id,
                            old(
                                'categorias',
                                $producto->categorias->pluck('id')->all()
                            )
                        ))
                    >
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>

            <small class="text-muted">
                Puedes seleccionar varias categorías.
            </small>
        </div>

        {{-- AGREGAR IMÁGENES --}}
        <div class="mb-3">
            <label for="imagenes" class="form-label">
                Agregar nuevas imágenes
            </label>

            <input
                id="imagenes"
                name="imagenes[]"
                type="file"
                class="form-control"
                accept="image/jpeg,image/png,image/webp"
                multiple
            >

            <small class="text-muted">
                JPG, PNG o WEBP. Máximo 2 MB por imagen.
                Hasta 5 imágenes por producto.
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            Guardar cambios
        </button>

        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            Cancelar
        </a>
    </form>

    <hr class="my-4">

    {{-- ADMINISTRACIÓN DE IMÁGENES --}}
    <h3>Imágenes actuales</h3>

    @if ($producto->imagenes->isNotEmpty())

        <div class="row g-3">

            @foreach ($producto->imagenes->sortByDesc('principal') as $imagen)

                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm">

                        <img
                            src="{{ asset('storage/' . $imagen->ruta) }}"
                            alt="{{ $producto->nombre }}"
                            class="img-fluid rounded"
                            style="height: 220px; width: 100%; object-fit: contain; background: #f8f9fa;"
                        >

                        <div class="card-body text-center">

                            @if ($imagen->principal)

                                <span class="badge bg-success mb-3">
                                    Imagen principal
                                </span>

                            @else

                                <span class="badge bg-secondary mb-3">
                                    Imagen adicional
                                </span>

                                {{-- CAMBIAR IMAGEN PRINCIPAL --}}
                                <form
                                    action="{{ route('productos.imagenes.principal', [$producto, $imagen]) }}"
                                    method="POST"
                                    class="mb-2"
                                >
                                    @csrf
                                    @method('PUT')

                                    <button
                                        type="submit"
                                        class="btn btn-outline-primary btn-sm"
                                    >
                                        Hacer principal
                                    </button>
                                </form>

                            @endif

                            {{-- ELIMINAR IMAGEN --}}
                            <form
                                action="{{ route('productos.imagenes.destroy', [$producto, $imagen]) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar esta imagen?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-outline-danger btn-sm"
                                >
                                    Eliminar imagen
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            @endforeach

        </div>

    @else

        <p class="text-muted">
            Este producto todavía no tiene imágenes.
        </p>

    @endif

</div>
@endsection
