<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Evaluación de Créditos</title>
</head>
<body>

    <h2>Sistema de Evaluación de Créditos</h2>

    <form method="POST">

        <label>Nombre del cliente:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Ingreso mensual:</label>
        <input type="number" step="0.01" name="ingreso" required>
        <br><br>

        <label>Años de antigüedad laboral:</label>
        <input type="number" name="antiguedad" required>
        <br><br>

        <button type="submit">
            Evaluar Crédito
        </button>

    </form>

    <?php

    if ($_POST) {

        $nombre = $_POST['nombre'];
        $ingreso = $_POST['ingreso'];
        $antiguedad = $_POST['antiguedad'];

        function evaluarCredito($ingreso, $antiguedad) {
            if ($ingreso > 2500 && $antiguedad > 2) {
                return "Crédito Aprobado";
            } else {
                return "Crédito Rechazado";
            }
        }

        echo "<hr>";
        echo "<strong>Cliente: </strong>" . $nombre;
        echo "<br>";

        echo "<strong>Ingreso mensual: </strong>$" . $ingreso;
        echo "<br>";

        echo "<strong>Antigüedad laboral: </strong>" . $antiguedad . " años";
        echo "<br><br>";

        $resultado = evaluarCredito($ingreso, $antiguedad);
        echo "<strong>Estado de la solicitud: </strong>" . $resultado;
        echo "<br>";
    }

    ?>

</body>
</html>