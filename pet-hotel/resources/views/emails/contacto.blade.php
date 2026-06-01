<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: 'Segoe UI', Roboto, sans-serif; background: #fffaf0; padding: 20px; color: #444;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #f0e6d2; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        
        <!-- Encabezado -->
        <h2 style="color: #dd6b20; text-align: center;">¡Nueva solicitud de contacto recibida! 🐶</h2>

        <!-- Mensaje principal -->
        <p style="font-size: 16px; line-height: 1.6;">
            Se ha recibido un mensaje desde el formulario de contacto de la web.
        </p>

        <!-- Detalles -->
        <h4 style="color: #444; margin-top: 20px;">Detalles del mensaje:</h4>
        <ul style="padding-left: 20px; font-size: 15px;">
            <li><strong>Nombre:</strong> {{ $datos['nombre'] }}</li>
            <li><strong>Teléfono:</strong> {{ $datos['telefono'] }}</li>
            <li><strong>Motivo:</strong> {{ $datos['motivo'] }}</li>
            <li><strong>Descripción:</strong><br>{{ $datos['descripcion'] }}</li>
        </ul>

        <!-- Cierre -->
        <p style="margin-top: 30px; font-size: 15px;">
            Este correo se ha generado automáticamente desde el sitio web de <strong>Pet Hotel</strong>.
        </p>
    </div>
</body>
</html>
