<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vendiste un producto - Mercado Nova</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f7f3e8; padding:20px; color:#333;">

    <div style="max-width:600px; margin:auto; background:white; padding:30px; border-radius:12px;">

        <h1 style="color:#1d4d3b;">Mercado Nova</h1>

        <h2>¡Vendiste un producto, {{ $venta->vendedor->name }}!</h2>

        <p>
            El gerente de Mercado Nova validó la venta
            <strong>#{{ $venta->id }}</strong>.
        </p>

        <hr>

        <h3>Producto vendido</h3>

        <p><strong>Producto:</strong> {{ $venta->producto->nombre ?? 'Producto no disponible' }}</p>
        <p><strong>Total:</strong> ${{ number_format((float) $venta->total, 2) }}</p>
        <p><strong>Fecha de compra:</strong> {{ $venta->fecha?->format('d/m/Y') ?? $venta->fecha }}</p>

        <hr>

        <h3>Datos del comprador</h3>

        <p><strong>Nombre:</strong> {{ trim(($venta->cliente->name ?? '') . ' ' . ($venta->cliente->apellidos ?? '')) ?: 'No disponible' }}</p>
        <p><strong>Correo:</strong> {{ $venta->cliente->email ?? 'No disponible' }}</p>
        <p><strong>Teléfono:</strong> {{ $venta->cliente->phone ?? 'No registrado' }}</p>

        <hr>

        <p>
            <strong>Validada por:</strong>
            {{ $venta->gerenteValidador->name ?? 'Gerente de Mercado Nova' }}
            el {{ $venta->validada_at?->format('d/m/Y H:i') ?? 'No disponible' }}.
        </p>

        <p>El comprador recibió tu correo para ponerse en contacto contigo.</p>

        <p style="color:#1d4d3b;">
            <strong>Mercado Nova</strong><br>
            Café, cacao y artesanías de Chiapas.
        </p>

    </div>

</body>
</html>
