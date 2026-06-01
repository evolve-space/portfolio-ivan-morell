<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Error 404 - Página no encontrada</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #ffbb8d;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      height: 100vh;
      text-align: center;
    }

    h1 {
      font-size: 6rem;
      margin: 0;
      color: #ffffff;
      background-color: #d75c00;
      padding: 0.2em 0.6em;
      border-radius: 10px;
    }

    .badge {
      background-color: #d75c00;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      margin-top: 0.5rem;
      display: inline-block;
      font-weight: bold;
      transform: rotate(-2deg);
    }

    p {
      margin-top: 1rem;
      font-size: 1.2rem;
      color: #333;
    }

    a {
      display: inline-block;
      margin-top: 1.5rem;
      padding: 0.75rem 1.5rem;
      background-color: #d75c00;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s;
    }

    a:hover {
      background-color: #c15000;
    }

    img {
      max-height: 300px;
      margin-bottom: 2rem;
    }
  </style>
</head>

<body>

  <h1>429</h1>
  <div class="badge">Demasiadas peticiones</div>
  <p>Has realizado demasiadas solicitudes en poco tiempo. Por favor, espera un momento.</p>
  <a href="{{ url('/') }}">Volver al inicio</a>

</body>

</html>