<?php
// calcular.php

/**
 * Realiza los cálculos financieros de la matrícula.
 * @return array Arreglo asociativo con el desglose de los montos.
 */
function calcularMontosMatricula($cantidad_cursos, $turno) {
    $costo_por_curso = 150.00;
    $subtotal = $cantidad_cursos * $costo_por_curso;

    $descuento = 0;
    $recargo = 0;

    // Descuento del 10% por más de 5 cursos
    if ($cantidad_cursos > 5) {
        $descuento = $subtotal * 0.10;
    }

    // Recargo del 5% por turno Noche
    if ($turno === 'noche') { 
        $recargo = $subtotal * 0.05;
    }

    $total_a_pagar = ($subtotal - $descuento) + $recargo;

    return [
        'subtotal'       => $subtotal,
        'descuento'      => $descuento,
        'recargo'        => $recargo,
        'total_a_pagar'  => $total_a_pagar
    ];
}
?>