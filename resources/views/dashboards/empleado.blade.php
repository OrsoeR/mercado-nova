@extends('layouts.app')

@section('title', 'Panel de empleado')

@section('content')
    <div class="page-head">
        <div>
            <span class="badge badge-empleado">Empleado</span>
            <h1 style="margin-top:.4rem;">Panel de empleado</h1>
            <p class="muted" style="margin:0;">
                Bienvenido, {{ auth()->user()->name }}. Estas son tus herramientas de trabajo.
            </p>
        </div>

        <div class="card" style="padding:1rem 1.4rem;">
            <div class="muted" style="font-size:.85rem;">Clientes registrados</div>
            <div class="stat">{{ $totalClientes }}</div>
        </div>
    </div>

    <div class="grid">

        {{-- PEDIDOS --}}
        <a href="{{ route('ventas.index') }}" class="card option" style="text-decoration:none;color:inherit;">
            <div class="icon">📋</div>
            <h3>Pedidos por atender</h3>
            <p class="muted">
                Consulta las ventas relacionadas con tus productos y pedidos.
            </p>
            <span class="btn" style="display:inline-block;margin-top:.8rem;">
                Ver pedidos
            </span>
        </a>

        {{-- INVENTARIO --}}
        <a href="{{ route('productos.index') }}" class="card option" style="text-decoration:none;color:inherit;">
            <div class="icon">🏷️</div>
            <h3>Inventario</h3>
            <p class="muted">
                Consulta, crea, edita y administra tus productos.
            </p>
            <span class="btn" style="display:inline-block;margin-top:.8rem;">
                Administrar productos
            </span>
        </a>

        {{-- ATENCIÓN --}}
        <div class="card option">
            <div class="icon">💬</div>
            <h3>Atención a clientes</h3>
            <p class="muted">
                Próximamente podrás gestionar dudas y solicitudes de los clientes.
            </p>
            <span class="btn btn-light" style="display:inline-block;margin-top:.8rem;">
                Próximamente
            </span>
        </div>

    </div>
@endsection
