<?php
// validar.php

/**
 * Valida los datos recibidos del formulario de matrícula.
 * @return array Arreglo con los mensajes de error encontrados.
 */
function validarMatricula($codigo, $nombre, $carrera, $ciclo, $turno, $cursos) {
    $errores = [];

    // Validar campos obligatorios
    if ($codigo === '' || $nombre === '' || $carrera === '' || $turno === '') {
        $errores[] = "Todos los campos de texto y listas desplegables son obligatorios.";
    }

    // Validación de código negativo
    if (is_numeric($codigo) && $codigo < 0) {
        $errores[] = "El código del estudiante no puede ser un número negativo.";
    }

    // Validación del rango de ciclos
    if ($ciclo < 1 || $ciclo > 10) {
        $errores[] = "El ciclo debe estar entre el 1 y el 10.";
    }

    // Validación del mínimo de cursos
    $cantidad_cursos = count($cursos);
    if ($cantidad_cursos < 3) {
        $errores[] = "Debes seleccionar un mínimo de 3 cursos para poder matricularte.";
    }

    return $errores;
}
?>