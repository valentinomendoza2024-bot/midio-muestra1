<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reserva de Hotel</title>
</head>
<body>

    <h2>Sistema de Reserva de Hotel</h2>

    <form method="POST">

        <label>Cliente:</label>
        <input type="text" name="cliente" required>
        <br><br>

        <label>Tipo de habitación:</label>
        <select name="tipo_habitacion" required>
            <option value="Simple">Simple</option>
            <option value="Doble">Doble</option>
            <option value="Suite">Suite</option>
        </select>
        <br><br>

        <label>Número de noches:</label>
        <input type="number" name="noches" min="1" required>
        <br><br>

        <button type="submit">
            Calcular Hospedaje
        </button>

    </form>

    <?php

    if ($_POST) {

        $cliente = $_POST['cliente'];
        $tipo_habitacion = $_POST['tipo_habitacion'];
        $noches = $_POST['noches'];

        function obtenerPrecioPorNoche($habitacion) {
            if ($habitacion == "Simple") {
                return 80;
            } elseif ($habitacion == "Doble") {
                return 120;
            } elseif ($habitacion == "Suite") {
                return 250;
            }
        }

        $precio_noche = obtenerPrecioPorNoche($tipo_habitacion);

        $total_pagar = $precio_noche * $noches;

        echo "<hr>";
        echo "<strong>Cliente: </strong>" . $cliente;
        echo "<br>";

        echo "<strong>Habitación: </strong>" . $tipo_habitacion;
        echo "<br>";

        echo "<strong>Noches: </strong>" . $noches;
        echo "<br>";

        echo "<strong>Precio por noche: </strong>$" . $precio_noche;
        echo "<br>";

        echo "<strong>Total a pagar: </strong>$" . $total_pagar;
        echo "<br>";
    }

    ?>

</body>
</html>