<!DOCTYPE html>
<html>
<head>
    <title>Pagar Presupuesto</title>
</head>
<body>
    <h1>Pagar presupuesto personalizado</h1>

    <form action="{{ route('stripe.checkout') }}" method="POST">
        @csrf
        <label>Descripción del presupuesto:</label><br>
        <input type="text" name="descripcion" value="Presupuesto web canina" required><br><br>

        <label>Importe (en euros):</label><br>
        <input type="number" name="importe" value="499.00" step="0.01" required><br><br>

        <button type="submit">Ir a pagar</button>
    </form>
</body>
</html>
