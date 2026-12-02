
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de acceso</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f6fb; font-family:Arial, Helvetica, sans-serif;">

    <div style="max-width:600px; margin:30px auto; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">

        <div style="background:#0f172a; padding:25px; text-align:center;">
            <h1 style="margin:0; color:#ffffff; font-size:26px;">
                Mercado Nova
            </h1>
            <p style="margin:8px 0 0; color:#cbd5e1;">
                Verificación de seguridad
            </p>
        </div>

        <div style="padding:30px;">
            <h2 style="color:#1e293b;">
                Hola, {{ $userName }}
            </h2>

            <p style="color:#475569; font-size:16px; line-height:1.6;">
                Hemos recibido una solicitud para iniciar sesión en tu cuenta.
                Utiliza el siguiente código para verificar tu identidad.
            </p>

            <div style="margin:25px 0; padding:20px; background:#eff6ff; border-radius:10px; text-align:center;">
                <p style="margin:0 0 10px; color:#64748b;">
                    Tu código de verificación
                </p>

                <div style="font-size:36px; font-weight:bold; letter-spacing:10px; color:#1d4ed8;">
                    {{ $code }}
                </div>
            </div>

            <p style="color:#475569; font-size:15px; line-height:1.6;">
                <strong>Este código vence en 5 minutos.</strong>
                No compartas este código con nadie.
            </p>

            <p style="color:#64748b; font-size:14px; line-height:1.6;">
                Si no solicitaste iniciar sesión, puedes ignorar este correo.
            </p>
        </div>

        <div style="background:#f8fafc; padding:20px; text-align:center;">
            <p style="margin:0; color:#94a3b8; font-size:12px;">
                Mercado Nova | Sistema de comercio electrónico
            </p>
        </div>

    </div>

</body>
</html>
