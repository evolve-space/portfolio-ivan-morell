<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resguardo de pago</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            font-size: 14px;
            color: #333;
            background-color: #fefcf9;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border: 1px solid #f0e6d2;
            border-radius: 8px;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 100px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #dd6b20;
            margin-bottom: 30px;
        }

        p {
            line-height: 1.6;
            margin-bottom: 10px;
        }

        ul {
            padding-left: 20px;
            margin-top: 10px;
            margin-bottom: 30px;
        }

        li {
            margin-bottom: 8px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 40px;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Logo -->
        <div class="logo">
            <img src="https://i.imgur.com/NtX5Mnl.jpeg" alt="Pet Hotel Logo">
        </div>

        <h2>Resguardo de pago - Pet Hotel</h2>

        <p><strong>Nombre del cliente:</strong> {{ $usuario->name }}</p>
        <p><strong>Reserva para:</strong> {{ $reserva->nombre_animal }}</p>

        <h4>Detalles de la reserva:</h4>
        <ul>
            <li><strong>Fechas:</strong> {{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y') }}</li>
            <li><strong>Importe pagado:</strong> {{ number_format($reserva->precio, 2, ',', '.') }} €</li>
            <li><strong>Fecha del pago:</strong> {{ \Carbon\Carbon::parse($reserva->pagado_en)->format('d/m/Y H:i') }}</li>
            <li><strong>Método de pago:</strong> Tarjeta</li>
        </ul>

        <p>Gracias por confiar en <strong>Pet Hotel</strong>. Nos encantará cuidar de {{ $reserva->nombre_animal }} </p>

        <div class="footer">
            Pet Hotel · Tu segundo hogar para peludos felices<br>
            Este documento es una confirmación del pago realizado por el cliente.
        </div>
    </div>
</body>
</html>
