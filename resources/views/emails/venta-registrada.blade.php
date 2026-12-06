<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Venta validada - Mercado Nova</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f7f3e8; padding:20px; color:#333;">

    <div style="max-width:600px; margin:auto; background:white; padding:30px; border-radius:12px;">

        <h1 style="color:#1d4d3b;">Mercado Nova</h1>

        <h2>¡Compra validada!</h2>

        <p>
            La siguiente compra ha sido validada correctamente por el gerente
            de Mercado Nova.
        </p>

        <hr>

        <h3>Detalle de la compra</h3>

        <p>
            <strong>Número de venta:</strong>
            #{{ $venta->id }}
        </p>

        <p>
            <strong>Producto:</strong>
            {{ $venta->producto->nombre ?? 'Producto no disponible' }}
        </p>

        <p>
            <strong>Fecha de compra:</strong>
            {{ $venta->fecha?->format('d/m/Y') ?? $venta->fecha }}
        </p>

        <p>
            <strong>Cantidad:</strong>
            1 unidad
        </p>

        <p>
            <strong>Total:</strong>
            ${{ number_format((float) $venta->total, 2) }}
        </p>

        <hr>

        <h3>Datos de la operación</h3>

        <p>
            <strong>Cliente:</strong>
            {{ $venta->cliente->name ?? 'No disponible' }}
        </p>

        <p>
            <strong>Vendedor:</strong>
            {{ $venta->vendedor->name ?? 'No disponible' }}
        </p>

        <p>
            <strong>Validada por:</strong>
            {{ $venta->gerenteValidador->name ?? 'Gerente de Mercado Nova' }}
        </p>

        <p>
            <strong>Fecha de validación:</strong>
            {{ $venta->validada_at?->format('d/m/Y H:i') ?? 'No disponible' }}
        </p>

        <hr>

        <p>
            La venta ha sido confirmada dentro del sistema.
            Conserva este correo como referencia de la operación.
        </p>

        <p>
            Gracias por apoyar a los productores locales de Chiapas.
        </p>

        <p style="color:#1d4d3b;">
            <strong>Mercado Nova</strong><br>
            Café, cacao y artesanías de Chiapas.
        </p>

    </div>

</body>
</html>
