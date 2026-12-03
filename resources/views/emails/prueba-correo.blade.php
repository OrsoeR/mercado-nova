<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de correo - Mercado Nova</title>
</head>
<body style="font-family: Arial, sans-serif; background : #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 10px;">
        <h1 style="color: #159b85;">Mercado Nova</h1>
        <h2>¡Prueba de correo exitosa!</h2>
        <p>Este es un mensaje de prueba del sistema Mercado Nova.</p>
        <p>Se verificó que la aplicación puede enviar correos electrónicos correctamente mediante SMTP.</p>
        <hr>
        <p><strong>Venta utilizada:</strong> #{{ $venta->id }}</p>
        <p><strong>Estado actual:</strong> {{ ucfirst($venta->estado) }}</p>
        <p style="color: #777; font-size: 13px;">
            Este mensaje no representa una validación ni modifica el estado de la venta.
        </p>
    </div>
</body>
</html>
