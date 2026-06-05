<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Boleta de Venta</title>
</head>
<body>

    <h2>Sistema de Boleta de Venta</h2>

    <form method="POST">

        <label>Producto:</label>
        <input type="text" name="producto" required>
        <br><br>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" required>
        <br><br>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" required>
        <br><br>

        <button type="submit">
            Generar Boleta
        </button>

    </form>

    <?php

    if ($_POST) {

        $producto = $_POST['producto'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];

        function calcularTotal($precio, $cantidad) {
            $subtotal = $precio * $cantidad;
            
            if ($subtotal > 100) {
                $descuento = $subtotal * 0.10;
                return $subtotal - $descuento;
            } else {
                return $subtotal;
            }
        }

        echo "<hr>";
        echo "<strong>Producto: </strong>" . $producto;
        echo "<br>";

        echo "<strong>Precio: </strong>$" . $precio;
        echo "<br>";

        echo "<strong>Cantidad: </strong>" . $cantidad;
        echo "<br>";

        echo "<strong>Subtotal: </strong>$" . ($precio * $cantidad);
        echo "<br>";

        echo "<strong>Total a pagar: </strong>$" . calcularTotal($precio, $cantidad);
        echo "<br>";
    }

    ?>
    
</body>
</html>