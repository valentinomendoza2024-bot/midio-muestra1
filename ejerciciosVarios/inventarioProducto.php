<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inventario de Productos</title>
</head>
<body>

    <h2>Sistema de Inventario</h2>

    <form method="POST">

        <label>Nombre del producto:</label>
        <input type="text" name="nombre">
        <br><br>

        <label>Stock actual:</label>
        <input type="number" name="stock">
        <br><br>

        <label>Cantidad vendida:</label>
        <input type="number" name="cantidad">
        <br><br>

        <button type="submit">
            Agregar
        </button>

    </form>

    <?php

    if ($_POST) {

        $nombre = $_POST['nombre'];
        $stock = $_POST['stock'];
        $cantidad = $_POST['cantidad'];

        function estado($stock, $cantidad) {

            if ($cantidad > $stock) {
                return "No hay stock suficiente";
            } else {
                return $stock - $cantidad;
            }
        }

        echo "Producto: " . $nombre;
        echo "<br>";

        echo "Cantidad vendida: " . $cantidad;
        echo "<br>";

        echo "Stock: " . estado($stock, $cantidad);
        echo "<br>";
    }

    ?>

</body>
</html>