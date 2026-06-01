<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva Confirmada</title>
</head>
<body style="font-family: 'Segoe UI', Roboto, sans-serif; background: #fffaf0; padding: 20px; color: #444;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #f0e6d2; box-shadow: 0 0 10px rgba(0,0,0,0.05);">


        <!-- Encabezado -->
        <h2 style="color: #dd6b20; text-align: center;">¡Tu reserva ha sido confirmada! 🐾</h2>

        <!-- Cuerpo -->
        <p style="font-size: 16px; line-height: 1.6;">
            Hola {{ $usuario->name }},
        </p>

        <p style="font-size: 16px; line-height: 1.6;">
            Nos alegra informarte que la reserva para <strong>{{ $reserva->nombre_animal }}</strong> ha sido <strong>confirmada</strong>.
        </p>

        <p style="font-size: 16px; line-height: 1.6;">
            Ya puedes acceder a tu panel para elegir el <strong>método de pago</strong>. Por defecto se ha establecido <strong>Efectivo</strong>.
        </p>

        <!-- Botón -->
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/reservas') }}" style="display: inline-block; padding: 14px 28px; background-color: #10b981; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold;">
                🗓️ Gestionar reserva
            </a>
        </p>

        <!-- Despedida -->
        <p style="font-size: 15px; color: #666; line-height: 1.5;">
            Gracias por confiar en Pet Hotel. ¡Nos encantará recibir a {{ $reserva->nombre_animal }}!
        </p>

        <p style="margin-top: 30px; font-size: 15px;">
            Con cariño,<br>
            <strong>El equipo de Pet Hotel</strong><br>
            <em>Tu segundo hogar para peludos felices</em> 🐶
        </p>
    </div>
</body>
</html>
