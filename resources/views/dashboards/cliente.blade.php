@extends('layouts.app')

@section('title', 'Panel de cliente')

@section('content')
    <div class="page-head">
        <div>
            <span class="badge badge-cliente">Cliente</span>
            <h1 style="margin-top:.4rem;">Hola, {{ auth()->user()->name }}</h1>
            <p class="muted" style="margin:0;">Desde aquí puedes comprar y revisar tus pedidos.</p>
        </div>
    </div>

    <div class="grid">

        <a href="{{ route('catalogo.index') }}" class="card option" style="text-decoration:none;color:inherit;">
            <div class="icon">🛍️</div>
            <h3>Catálogo</h3>
            <p class="muted">Explora café, cacao, miel y artesanías.</p>
        </a>

        <a href="{{ route('carrito.index') }}" class="card option" style="text-decoration:none;color:inherit;">
            <div class="icon">🛒</div>
            <h3>Mi carrito</h3>
            <p class="muted">Revisa los productos que vas a comprar.</p>
        </a>

        <a href="{{ route('pedidos.index') }}" class="card option" style="text-decoration:none;color:inherit;">
            <div class="icon">📦</div>
            <h3>Mis pedidos</h3>
            <p class="muted">Consulta tus compras registradas.</p>
        </a>

        <div class="card option">
            <div class="icon">👤</div>
            <h3>Mi perfil</h3>
            <p class="muted">{{ auth()->user()->email }}</p>
        </div>

    </div>
@endsection