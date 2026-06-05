<?php
$servidor = "localhost";
$bd = "colegio_new";
$usuario = "root";
$contrasena = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$bd",
        $usuario,
        $contrasena
    );

    $nombre = $_POST["nombre"];
    $carrera = $_POST["carrera"];

    $sql = "INSERT INTO estudiantes
            (nombre, carrera)
            VALUES (?, ?)";

    $stmt = $conexion->prepare($sql);
    
    $stmt->execute([
        $nombre, 
        $carrera
    ]);

    echo "Registro guardado correctamente";

} catch(PDOException $e) {
    echo "Error: " . 
        $e->getMessage();
}
?>