<?php
// procesar.php

// 1. Incluimos los módulos de validación y cálculo
require_once 'validar.php';
require_once 'calcular.php';

$errores = [];

// 2. Validar que se haya enviado por el método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errores[] = "Acceso no válido. Por favor envíe el formulario desde la página principal.";
} else {
    // 3. Recibir los datos usando el operador de fusión nula (??)
    $codigo  = trim($_POST['codigo'] ?? '');
    $nombre  = trim($_POST['nombre'] ?? '');
    $carrera = trim($_POST['carrera'] ?? '');
    $ciclo   = (int)($_POST['ciclo'] ?? 0);
    $turno   = trim($_POST['turno'] ?? '');
    $cursos  = $_POST['cursos'] ?? []; 

    // 4. VALIDACIONES (Llamada al módulo validar.php)
    $errores = validarMatricula($codigo, $nombre, $carrera, $ciclo, $turno, $cursos);

    $cantidad_cursos = count($cursos);

    // 5. REGLAS DE NEGOCIO (Llamada al módulo calcular.php - Solo si no hay errores)
    if (empty($errores)) {
        $resultados = calcularMontosMatricula($cantidad_cursos, $turno);
        
        // Extraemos los montos calculados para usarlos en el HTML inferior
        $subtotal       = $resultados['subtotal'];
        $descuento      = $resultados['descuento'];
        $recargo        = $resultados['recargo'];
        $total_a_pagar  = $resultados['total_a_pagar'];
    }
}
?>