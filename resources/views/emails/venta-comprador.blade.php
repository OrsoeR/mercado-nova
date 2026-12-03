<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu compra fue validada - Mercado Nova</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f7f3e8; padding:20px; color:#333;">

    <div style="max-width:600px; margin:auto; background:white; padding:30px; border-radius:12px;">

        <h1 style="color:#1d4d3b;">Mercado Nova</h1>

        <h2>Tu compra fue validada, {{ $venta->cliente->name }}</h2>

        <p>
            El gerente de Mercado Nova validó tu compra
            <strong>#{{ $venta->id }}</strong>.
        </p>

        <hr>

        <h3>Detalle de la compra</h3>

        <p><strong>Producto:</strong> {{ $venta->producto->nombre ?? 'Producto no disponible' }}</p>
        <p><strong>Total:</strong> ${{ number_format((float) $venta->total, 2) }}</p>
        <p><strong>Fecha de compra:</strong> {{ $venta->fecha?->format('d/m/Y') ?? $venta->fecha }}</p>

        <hr>

        <h3>Datos del vendedor</h3>

        <p><strong>Vendedor:</strong> {{ $venta->vendedor->name ?? 'No disponible' }}</p>
        <p>
            <strong>Correo del vendedor:</strong>
            <a href="mailto:{{ $venta->vendedor->email }}">{{ $venta->vendedor->email }}</a>
        </p>

        <h3>¿Cómo contactar al vendedor?</h3>

        <p>
            Escribe un correo a <strong>{{ $venta->vendedor->email }}</strong>
            indicando tu número de venta <strong>#{{ $venta->id }}</strong>
            para acordar la entrega de tu producto.
        </p>

        <p style="color:#1d4d3b;">
            <strong>Mercado Nova</strong><br>
            Café, cacao y artesanías de Chiapas.
        </p>

    </div>

</body>
</html>
