<?php
// Verificamos que los datos vengan por POST para evitar errores si recargan la página
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acceso no válido. Por favor envíe el formulario.");
}

// LIMPIEZA DE DATOS: 
// Usamos trim() para eliminar cualquier espacio en blanco accidental que el 
// usuario haya dejado al principio o al final de lo que escribió en el formulario.
// El '??' en $sistema evita un error si el usuario no seleccionó ninguna opción.
$nombre = trim($_POST['nombre']);
$cargo = trim($_POST['cargo']);
$horas = trim($_POST['horas']);
$pagoHora = trim($_POST['pagoHora']);
$bonificacion = trim($_POST['bonificacion']);
$sistema = trim($_POST['sistema'] ?? ''); // Evita error si no marcan ningún radio button

// VALIDACIONES
if (empty($nombre) || 
    empty($cargo) || 
    empty($horas) || 
    empty($pagoHora) || 
    empty($bonificacion) ||
    empty($sistema)) 
{
    die("Todos los campos son obligatorios.");
}

if ($horas < 0 || $pagoHora < 0 || $bonificacion < 0) {
    die("No se permiten números negativos.");
}

// HORAS EXTRAS
$extra = 0;

if ($horas > 160) {
    $horasExtra = $horas - 160;
    $extra = $horasExtra * ($pagoHora * 1.5);
}

// SUELDO BRUTO
$sueldoBruto = ($horas * $pagoHora) + $bonificacion + $extra;

// AFP O ONP
if ($sistema == "AFP") {
    $descuento = $sueldoBruto * 0.13;
} else {
    $descuento = $sueldoBruto * 0.10;
}

// IMPUESTO
$impuesto = 0;

if ($sueldoBruto > 3000) {
    $impuesto = $sueldoBruto * 0.08;
}

// NETO
$sueldoNeto = $sueldoBruto - $descuento - $impuesto;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="resultado">
            <h2>Boleta de Pago</h2>
            <p>
                <strong>Trabajador:</strong>
                <?php echo htmlspecialchars($nombre); ?>
            </p>

            <p>
                <strong>Cargo:</strong>
                <?php echo htmlspecialchars($cargo); ?>
            </p>

            <p>
                <strong>Sistema:</strong>
                <?php echo htmlspecialchars($sistema); ?>
            </p>
            <hr>
            <p>
                Sueldo Bruto:
                <strong>S/ <?php echo number_format($sueldoBruto, 2); ?></strong>
            </p>

            <p>
                Descuento:
                <strong>S/ <?php echo number_format($descuento, 2); ?></strong>
            </p>

            <p>
                Impuesto:
                <strong>S/ <?php echo number_format($impuesto, 2); ?></strong>
            </p>

            <p>
                Sueldo Neto:
                <strong>S/ <?php echo number_format($sueldoNeto, 2); ?></strong>
            </p>

            <button href="index.php">Volver</button>
        </div>
    </div>
</body>
</html>