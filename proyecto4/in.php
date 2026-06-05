<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POO EN PHP</title>
</head>
<body>
    <h2>Ejemplo de POO en PHP</h2>

    <?php
    class Estudiante {
        public $nombre;
        public $carrera;

        public function mostrarDato() {
            return "Nombre: " . $this->nombre . 
                   "<br>Carrera: " . $this->carrera;
        }
    }
    
    $alumno = new Estudiante();

    $alumno->nombre = "Juan";
    $alumno->carrera = "Ingeniería de Software";

    echo $alumno->mostrarDato();

    ?>
</body>
</html>