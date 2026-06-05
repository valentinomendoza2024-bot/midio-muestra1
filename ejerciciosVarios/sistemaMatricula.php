<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Matrícula</title>
</head>
<body>

    <h2>Sistema de Matrícula</h2>

    <form method="POST">

        <label>Nombre del estudiante:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Carrera:</label>
        <select name="carrera" required>
            <option value="Sistemas">Sistemas</option>
            <option value="Contabilidad">Contabilidad</option>
            <option value="Administración">Administración</option>
        </select>
        <br><br>

        <label>Turno:</label>
        <select name="turno" required>
            <option value="Mañana">Mañana</option>
            <option value="Tarde">Tarde</option>
            <option value="Noche">Noche</option>
        </select>
        <br><br>

        <button type="submit">
            Calcular Matrícula
        </button>

    </form>

    <?php

    if ($_POST) {

        $nombre = $_POST['nombre'];
        $carrera = $_POST['carrera'];
        $turno = $_POST['turno'];

        function calcularMonto($carrera, $turno) {
            $costo = 0;

            // Determinamos el costo base según la carrera
            if ($carrera == "Sistemas") {
                $costo = 350;
            } elseif ($carrera == "Contabilidad") {
                $costo = 300;
            } elseif ($carrera == "Administración") {
                $costo = 280;
            }

            if ($turno == "Noche") {
                $costo = $costo + 50; 
            }

            return $costo;
        }

        echo "<hr>";
        echo "<strong>Nombre: </strong>" . $nombre;
        echo "<br>";

        echo "<strong>Carrera: </strong>" . $carrera;
        echo "<br>";

        echo "<strong>Turno: </strong>" . $turno;
        echo "<br>";

        echo "<strong>Monto a pagar: </strong>S/ " . calcularMonto($carrera, $turno);
        echo "<br>";
    }

    ?>
    
</body>
</html>