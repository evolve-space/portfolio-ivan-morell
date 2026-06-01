<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: 'Segoe UI', Roboto, sans-serif; background: #fffaf0; padding: 20px; color: #444;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #f0e6d2; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        
    
        <!-- Título -->
        <h2 style="color: #dd6b20; text-align: center;">💳 Resguardo de pago</h2>

        <!-- Contenido -->
        <p style="font-size: 16px; line-height: 1.6;">
            Hola {{ $usuario->name }},
        </p>

        <p style="font-size: 16px; line-height: 1.6;">
            Hemos recibido correctamente el pago de tu reserva para <strong>{{ $reserva->nombre_animal }}</strong>. Gracias por confiar en nosotros.
        </p>

        <!-- Detalles del pago -->
        <h4 style="margin-top: 20px; color: #444;">Detalles de la reserva:</h4>
        <ul style="padding-left: 20px; font-size: 15px;">
            <li><strong>Fechas:</strong> {{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y') }}</li>
            <li><strong>Importe pagado:</strong> {{ number_format($reserva->precio, 2, ',', '.') }} €</li>
            <li><strong>Fecha del pago:</strong> {{ \Carbon\Carbon::parse($reserva->pagado_en)->format('d/m/Y H:i') }}</li>
            <li><strong>Método de pago:</strong> Tarjeta</li>
        </ul>

        <!-- Botón -->
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/reservas') }}" style="display: inline-block; padding: 14px 28px; background-color: #10b981; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold;">
                🗓️ Ver mis reservas
            </a>
        </p>

        <!-- Cierre -->
        <p style="font-size: 15px; color: #666; line-height: 1.5;">
            Si tienes cualquier duda, no dudes en contactarnos.
        </p>

        <p style="margin-top: 30px; font-size: 15px;">
            Con cariño,<br>
            <strong>El equipo de Pet Hotel</strong><br>
            <em>Tu segundo hogar para peludos felices</em> 🐶
        </p>
    </div>
</body>
</html>
