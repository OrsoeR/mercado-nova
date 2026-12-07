@extends('layouts.app')

@section('title', 'Catálogo | Mercado Nova')

@section('content')
<style>
    .cat-layout { display: grid; grid-template-columns: 220px 1fr; gap: 24px; align-items: start; }

    /* Columna "Descubre" */
    .cat-side { background: var(--papel); border: 1px solid var(--borde); border-radius: 12px; padding: 16px 14px; position: sticky; top: 16px; }
    .cat-side h2 { font-size: 1.15rem; margin: 0 0 .15rem; }
    .cat-side .sub { color: var(--gris); font-size: .8rem; margin: 0 0 .8rem; }
    .cat-side ul { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 2px; }
    .cat-side a {
        display: flex; justify-content: space-between; align-items: center; gap: .5rem;
        padding: .45rem .6rem; border-radius: 8px; border-left: 3px solid transparent;
        color: var(--tinta); text-decoration: none; font-size: .93rem;
    }
    .cat-side a:hover { background: #f1ece0; }
    .cat-side a.activa { background: #e5f3ea; border-left-color: var(--verde); color: var(--verde); font-weight: 700; }
    .cat-side a.vacia { color: #a6aca8; }
    .cat-side .n { font-size: .78rem; color: var(--gris); }
    .cat-side hr { border: 0; border-top: 1px solid var(--borde); margin: .6rem 0; }

    /* Encabezado */
    .cat-head { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem; }
    .cat-head h1 { margin: 0; font-size: 1.5rem; }
    .cat-count { color: var(--gris); font-size: .92rem; }
    .cat-filtro { display: inline-flex; align-items: center; gap: .5rem; margin-bottom: 1rem; font-size: .92rem; }
    .cat-filtro .chip { background: #e5f3ea; color: var(--verde); padding: .2rem .7rem; border-radius: 999px; font-weight: 500; }

    /* Productos */
    .cat-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); }
    .prod { display: flex; flex-direction: column; background: #fff; border: 1px solid var(--borde); border-radius: 10px; overflow: hidden; color: inherit; text-decoration: none; transition: box-shadow .15s, transform .15s; }
    .prod:hover { box-shadow: 0 6px 18px rgba(31, 77, 58, .14); transform: translateY(-2px); }
    .prod-img { aspect-ratio: 1 / 1; background: #fff; border-bottom: 1px solid var(--borde); display: flex; align-items: center; justify-content: center; }
    .prod-img img { width: 100%; height: 100%; object-fit: contain; display: block; }
    .prod-img .sin-img { color: var(--gris); font-size: .85rem; }
    .prod-body { padding: 12px 14px 14px; display: flex; flex-direction: column; gap: 4px; flex: 1; }
    .prod-precio { font-size: 1.45rem; font-weight: 500; line-height: 1.1; color: var(--tinta); }
    .prod-precio sup { font-size: .6em; margin-left: 1px; vertical-align: top; position: relative; top: .1em; }
    .prod-nombre { font-size: .92rem; color: #333; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.6em; }
    .prod-cat { font-size: .75rem; color: var(--gris); }
    .prod-stock { font-size: .8rem; color: var(--ok); margin-top: auto; padding-top: 4px; }
    .prod-stock.poco { color: var(--acento); }

    /* Celular: la columna pasa arriba como fila de botones */
    @media (max-width: 760px) {
        .cat-layout { grid-template-columns: 1fr; gap: 14px; }
        .cat-side { position: static; padding: 12px; }
        .cat-side ul { flex-direction: row; flex-wrap: wrap; gap: 6px; }
        .cat-side a { border: 1px solid var(--borde); border-radius: 999px; padding: .3rem .75rem; font-size: .85rem; }
        .cat-side a.activa { border-color: var(--verde); }
        .cat-side hr { display: none; }
        .cat-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .prod-body { padding: 10px; }
        .prod-precio { font-size: 1.25rem; }
    }
</style>

<div class="cat-layout">

    {{-- Columna izquierda: Descubre --}}
    <aside class="cat-side">
        <h2>Descubre</h2>
        <p class="sub">Elige una categoría</p>

        <ul>
            <li>
                <a href="{{ route('catalogo.index') }}" class="{{ $categoriaActual ? '' : 'activa' }}">
                    <span>Todos los productos</span>
                    <span class="n">{{ $totalProductos }}</span>
                </a>
            </li>
        </ul>
        <hr>
        <ul>
            @foreach ($categorias as $categoria)
                <li>
                    <a
                        href="{{ route('catalogo.index', ['categoria' => $categoria->id]) }}"
                        class="{{ $categoriaActual && $categoriaActual->id === $categoria->id ? 'activa' : '' }} {{ $categoria->productos_count === 0 ? 'vacia' : '' }}"
                    >
                        <span>{{ $categoria->nombre }}</span>
                        <span class="n">{{ $categoria->productos_count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </aside>

    {{-- Columna derecha: productos --}}
    <section>
        <div class="cat-head">
            <div>
                <h1>🛍️ Catálogo Mercado Nova</h1>
                <p class="muted" style="margin:.2rem 0 0;">Descubre café, cacao, miel y artesanías de Chiapas.</p>
            </div>
            <span class="cat-count">{{ $productos->total() }} {{ $productos->total() === 1 ? 'producto' : 'productos' }}</span>
        </div>

        @if ($categoriaActual)
            <div class="cat-filtro">
                <span class="muted">Categoría:</span>
                <span class="chip">{{ $categoriaActual->nombre }}</span>
                <a href="{{ route('catalogo.index') }}">Ver todos</a>
            </div>
        @endif

        <div class="cat-grid">
            @forelse ($productos as $producto)
                @php
                    $imagenPrincipal = $producto->imagenes->firstWhere('principal', true)
                        ?? $producto->imagenes->first();

                    $precio = (float) $producto->precio;
                    $entero = number_format(floor($precio));
                    $centavos = (int) round(($precio - floor($precio)) * 100);
                @endphp

                <a href="{{ route('productos.show', $producto) }}" class="prod">
                    <div class="prod-img">
                        @if ($imagenPrincipal)
                            <img src="{{ asset('storage/' . $imagenPrincipal->ruta) }}" alt="{{ $producto->nombre }}" loading="lazy">
                        @else
                            <span class="sin-img">Sin imagen</span>
                        @endif
                    </div>

                    <div class="prod-body">
                        <div class="prod-precio">
                            ${{ $entero }}@if ($centavos > 0)<sup>{{ str_pad((string) $centavos, 2, '0', STR_PAD_LEFT) }}</sup>@endif
                        </div>
                        <div class="prod-nombre">{{ $producto->nombre }}</div>
                        <div class="prod-cat">{{ $producto->categorias->pluck('nombre')->join(' · ') }}</div>

                        @if ($producto->existencia <= 5)
                            <div class="prod-stock poco">¡Últimas {{ $producto->existencia }} disponibles!</div>
                        @else
                            <div class="prod-stock">{{ $producto->existencia }} disponibles</div>
                        @endif
                    </div>
                </a>
            @empty
                <div class="alert alert-success" style="grid-column: 1 / -1;">
                    @if ($categoriaActual)
                        No hay productos disponibles en «{{ $categoriaActual->nombre }}» por ahora.
                        <a href="{{ route('catalogo.index') }}">Ver todos los productos</a>
                    @else
                        Actualmente no hay productos disponibles.
                    @endif
                </div>
            @endforelse
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $productos->links() }}
        </div>

        @auth
            <div style="margin-top: 1.5rem;">
                <a href="{{ route('dashboard') }}" class="btn btn-light">Volver al panel</a>
            </div>
        @endauth
    </section>

</div>
@endsection