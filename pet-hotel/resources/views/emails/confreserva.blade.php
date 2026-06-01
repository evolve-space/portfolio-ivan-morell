<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Película Recomendada</title>
</head>
<body>
    <h1>¡Te han recomendado una película!</h1>
    <p>Hola,</p>
    <p>Un amigo te ha recomendado esta película en Filmi'n:</p>

    <h2>{{ $pelicula->titulo }}</h2>
    <p>{{ $pelicula->sinopsis }}</p>
    <p><a href="{{ $pelicula->homepage }}">Ver más</a></p>
    <p>¡Disfrútala!</p>
</body>
</html>
