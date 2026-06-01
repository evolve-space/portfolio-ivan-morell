<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: 'Segoe UI', Roboto, sans-serif; background: #fffaf0; padding: 20px; color: #444;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #f0e6d2; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        
 

        <!-- Encabezado -->
        <h2 style="color: #dd6b20; text-align: center;">¡Bienvenido a Pet Hotel! 🐾</h2>

        <!-- Mensaje principal -->
        <p style="font-size: 16px; line-height: 1.6;">
            ¡Hola {{ $notifiable->name }}!<br>
            Estamos encantados de tenerte con nosotros. Solo queda un paso más para comenzar a usar tu cuenta.
        </p>

        <p style="font-size: 16px; line-height: 1.6;">
            Por favor, confirma tu dirección de correo electrónico para activar tu cuenta.
        </p>

        <!-- Botón -->
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}" style="display: inline-block; padding: 14px 28px; background-color: #10b981; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold;">
                ✅ Verificar correo
            </a>
        </p>

        <!-- Cierre -->
        <p style="font-size: 15px; color: #666; line-height: 1.5;">
            Si no creaste esta cuenta, puedes ignorar este mensaje sin problema.
        </p>

        <!-- Despedida -->
        <p style="margin-top: 30px; font-size: 15px;">
            Con cariño,<br>
            <strong>El equipo de Pet Hotel</strong><br>
            <em>Tu segundo hogar para peludos felices</em> 🐶
        </p>
    </div>
</body>
</html>
