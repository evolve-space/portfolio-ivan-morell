<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: 'Segoe UI', Roboto, sans-serif; background: #fffaf0; padding: 20px; color: #444;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #f0e6d2; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        


        <!-- Encabezado -->
        <h2 style="color: #dd6b20; text-align: center;">¡Gracias por tu solicitud, {{ $user->name }}! 🐶</h2>

        <!-- Mensaje principal -->
        <p style="font-size: 16px; line-height: 1.6;">
            Hemos recibido tu solicitud de reserva para <strong>{{ $reserva->nombre_animal }}</strong> y la estamos revisando con mucho mimo. 🐾
        </p>

        <!-- Detalles -->
        <h4 style="color: #444; margin-top: 20px;">Detalles de tu reserva:</h4>
        <ul style="padding-left: 20px; font-size: 15px;">
            <li><strong>Fechas:</strong> {{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y') }}</li>
            <li><strong>Animal:</strong> {{ $reserva->nombre_animal }} ({{ $reserva->raza_animal ?? 'sin especificar' }})</li>
            <li><strong>Estado actual:</strong> {{ ucfirst($reserva->estado) }}</li>
        </ul>

        <!-- Botón -->
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ route('reservas.index') }}" style="display: inline-block; padding: 14px 28px; background-color: #10b981; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold;">
                🗓️ Ver mis reservas
            </a>
        </p>

        <!-- Cierre -->
        <p style="font-size: 15px; color: #666; line-height: 1.5;">
            Te avisaremos pronto para confirmar disponibilidad. Mientras tanto, prepárale la maleta a {{ $reserva->nombre_animal }}. ¡Nos encantará conocerlo!
        </p>

        <!-- Despedida -->
        <p style="margin-top: 30px; font-size: 15px;">
            Con cariño,<br>
            <strong>El equipo de Pet Hotel</strong><br>
            <em>Tu segundo hogar para peludos felices</em> 🐕
        </p>
    </div>
</body>
</html>
