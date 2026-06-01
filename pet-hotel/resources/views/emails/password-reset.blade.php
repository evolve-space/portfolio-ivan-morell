<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: 'Segoe UI', Roboto, sans-serif; background: #fffaf0; padding: 20px; color: #444;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #f0e6d2; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        
     
        <!-- Encabezado -->
        <h2 style="color: #dd6b20; text-align: center;">¡Hola humano! 🐾</h2>

        <!-- Mensaje -->
        <p style="font-size: 16px; line-height: 1.6;">
            Sabemos que a veces las cosas se nos olvidan (¡nos pasa incluso a los perritos!).<br>
            Has solicitado restablecer la contraseña para tu cuenta en <strong>Pet Hotel</strong>.
        </p>

        <!-- Botón -->
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}" style="display: inline-block; padding: 14px 28px; background-color: #fbbf24; color: #000; text-decoration: none; border-radius: 8px; font-weight: bold;">
                🐶 Restablecer contraseña
            </a>
        </p>

        <!-- Nota -->
        <p style="font-size: 15px; color: #666; line-height: 1.5;">
            Este enlace expirará en <strong>{{ $minutes }} minutos</strong>.<br>
            Si tú no solicitaste esto, puedes ignorar este correo. Ningún perrete ha sido afectado 🐾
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
