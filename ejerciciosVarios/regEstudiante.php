<!DOCTYPE html>
<html>
<head>
    <title>Registro de Estudiantes</title>
</head>
<body>

    <h2>Registro de Estudiantes</h2>

    <form method="POST">

        <label>Nombre:</label> 
        <input type="text" name="nombre">
        <br> <br>
        <label>Edad:</label> 
        <input type="number" name="edad">
        <br> <br>
        <label>Carrera:</label>
        <input type="text" name="carrera">
        <br> <br>
        <button type="submit">Enviar</button>

    </form>

    <?php

    if($_POST){

        $nombre = $_POST['nombre'];
        $edad = $_POST['edad'];
        $carrera = $_POST['carrera'];

        echo "<div class='resultado'>";
        echo "<h3>Información enviada al servidor</h3>";
        echo "<p><strong>Nombre:</strong> $nombre</p>";
        echo "<p><strong>Edad:</strong> $edad años</p>";
        echo "<p><strong>Carrera:</strong> $carrera</p>";
        echo "</div>";
    }

    ?>

</body>
</html>