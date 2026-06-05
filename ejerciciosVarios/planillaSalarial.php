<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Planilla Salarial</title>
</head>
<body>

    <h2>Sistema de Planilla Salarial</h2>

    <form method="POST">

        <label>Nombre del trabajador:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Sueldo base (S/):</label>
        <input type="number" step="0.01" name="sueldo_base" required>
        <br><br>

        <label>Horas extras trabajadas:</label>
        <input type="number" name="horas_extras" min="0" required>
        <br><br>

        <button type="submit">
            Calcular Sueldo
        </button>

    </form>

    <?php

    if ($_POST) {

        $nombre = $_POST['nombre'];
        $sueldo_base = $_POST['sueldo_base'];
        $horas_extras = $_POST['horas_extras'];

        $pago_horas_extra = $horas_extras * 25;
        $sueldo_bruto = $sueldo_base + $pago_horas_extra;
        $descuento_afp = $sueldo_bruto * 0.08;
        $sueldo_neto = $sueldo_bruto - $descuento_afp;

        echo "<hr>";
        echo "<strong>Nombre: </strong>" . $nombre;
        echo "<br>";

        echo "<strong>Sueldo base: </strong>S/ " . number_format($sueldo_base, 2);
        echo "<br>";

        echo "<strong>Pago horas extra: </strong>S/ " . number_format($pago_horas_extra, 2);
        echo "<br>";

        echo "<strong>Descuento AFP (8%): </strong>-S/ " . number_format($descuento_afp, 2);
        echo "<br>";

        echo "<h3>Sueldo neto: S/ " . number_format($sueldo_neto, 2) . "</h3>";
    }

    ?>

</body>
</html>