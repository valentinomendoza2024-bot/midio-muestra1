<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notas</title>
</head>
<body>

    <h2>Evaluar Nota</h2>

    <!-- Formulario -->
    <form method="POST">

        <label>Ingrese nota:</label>
        <input type="number" name="nota" required>

        <button>
            Evaluar
        </button>

    </form>

    <?php

        // Verificar si se envió el formulario
        if($_POST){

            $nota = $_POST['nota'];

            if($nota >= 11){

                echo "<h3>Aprobado</h3>";

            }else{

                echo "<h3>Desaprobado</h3>";

            }

        }

    ?>

</body>
</html>