<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h2>Evaluar Nota</h2>
    <form method="POST">

        <label>Ingrese nota:</label>
        <input type="number" name="nota" required>

        <button>
            Evaluar
        </button>

    </form>
    <?php
    //Crear una función que indique si un estudiante aprobó.
    if($_POST){
        $nota = $_POST['nota'];
        echo estado($nota);
    }
    function estado($nota){
        if($nota >= 11){
            return "Aprobado";
        }else{
            return "Desaprobado";
        }
    }
    ?>
</body>
</html>