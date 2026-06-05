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
        <label>Nombre:</label>
        <input type="text" name="nombre">
        <br> <br>

        <label>Ingrese nota:</label>
        <input type="number" name="nota">
        <br> <br>    

        <button>
            Evaluar
        </button>
    </form>
    
    <?php
    //Crear una función que indique si un estudiante aprobó.
    if($_POST){
        $nombre = $_POST['nombre'];
        $nota = $_POST['nota'];
    }
        function estado($nota){
            if($nota >= 11){
                return "Aprobado";  
            }else{
                return "Desaprobado";
            }
        }

        echo "Alumno: " . $nombre;
        echo "<br>";
        echo "Nota: " . $nota;
        echo "<br>";
        echo "Estado: " . estado($nota);
    ?>
</body>
</html>