<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de Matrícula</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="resultado">
            
            <?php if (!empty($errores)): ?>
                <div class="errores-caja">
                    <h2>⚠️ Se detectaron problemas:</h2>
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a href="index.php" class="btn-volver">Corregir datos</a>

            <?php else: ?>
                <h2>Resumen de Matrícula Exitosa</h2>
                <p><strong>Estudiante:</strong> <?php echo htmlspecialchars($nombre); ?> (<?php echo htmlspecialchars($codigo); ?>)</p>
                <p><strong>Carrera:</strong> <?php echo htmlspecialchars($carrera); ?></p>
                <p><strong>Turno:</strong> <?php echo htmlspecialchars(ucfirst($turno)); ?></p>
                <p><strong>Ciclo:</strong> <?php echo $ciclo; ?></p>
            
                <hr>
            
                <p><strong>Cursos matriculados (<?php echo $cantidad_cursos; ?>):</strong></p>
                <ul class="lista-cursos">
                    <?php foreach ($cursos as $curso): ?>
                        <li><?php echo htmlspecialchars($curso); ?></li>
                    <?php endforeach; ?>
                </ul>

                <hr>

                <p><strong>Subtotal:</strong> S/ <?php echo number_format($subtotal, 2); ?></p>
            
                <?php if ($descuento > 0): ?>
                    <p class="descuento"><strong>Descuento (10% por > 5 cursos):</strong> - S/ <?php echo number_format($descuento, 2); ?></p>
                <?php endif; ?>

                <?php if ($recargo > 0): ?>
                    <p><strong>Recargo (5% por turno noche):</strong> + S/ <?php echo number_format($recargo, 2); ?></p>
                <?php endif; ?>

                <h3 class="monto">Total a Pagar: S/ <?php echo number_format($total_a_pagar, 2); ?></h3>

                <a href="index.php" class="btn-volver">Realizar nueva matrícula</a>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>