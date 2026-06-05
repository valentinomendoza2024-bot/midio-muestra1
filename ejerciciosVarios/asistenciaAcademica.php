<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Asistencia Académica</title>
</head>
<body>

    <h2>Control de Asistencia Académica</h2>

    <form method="POST">

        <label>Nombre del estudiante:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Total de clases:</label>
        <input type="number" name="total_clases" min="1" required>
        <br><br>

        <label>Número de asistencias:</label>
        <input type="number" name="asistencias" min="0" required>
        <br><br>

        <button type="submit">
            Verificar Estado
        </button>

    </form>

    <?php

    if ($_POST) {

        $nombre = $_POST['nombre'];
        $total_clases = $_POST['total_clases'];
        $asistencias = $_POST['asistencias'];

        $porcentaje = ($asistencias / $total_clases) * 100;
        if ($porcentaje >= 70) {
            $estado = "Habilitado";
        } else {
            $estado = "Inhabilitado";
        }

        echo "<hr>";
        echo "<strong>Nombre: </strong>" . $nombre;
        echo "<br>";

        echo "<strong>Porcentaje de asistencia: </strong>" . number_format($porcentaje, 2) . "%";
        echo "<br>";

        echo "<strong>Estado: </strong>" . $estado;
        echo "<br>";
    }

    ?>

</body>
</html>