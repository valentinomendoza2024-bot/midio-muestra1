<!DOCTYPE html>
<html>
<head>
    <title>Tabla de Multiplicar</title>
</head>
<body>

    <h2>Tabla de Multiplicar</h2>

    <form method="POST">

        <label>Ingrese un número:</label>
        <input type="number" name="numero" required>
        <br> <br>
        <button type="submit">Mostrar Tabla</button>

    </form>

    <?php

    if($_POST){

        $numero = $_POST['numero'];

        echo "<div class='resultado'>";
        echo "<h3>Tabla del $numero</h3>";

        for($n = 1; $n <= 12; $n++){

            $resultado = $numero * $n;

            echo "$numero x $n = $resultado <br>";

        }

        echo "</div>";
    }
    
    ?>

</body>
</html>