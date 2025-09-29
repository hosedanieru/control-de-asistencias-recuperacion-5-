<?php
include "config.php";
include "functions.php";
$alumnos = getAlumnos($conn);
$sesiones = getSesiones($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Control de Asistencia</title>
</head>
<body>
    <h2>Lista de alumnos</h2>
    <ul>
        <?php while($a = $alumnos->fetch_assoc()): ?>
            <li><?php echo $a['nombre'] . " - " . $a['grupo']; ?></li>
        <?php endwhile; ?>
    </ul>

    <h2>Sesiones</h2>
    <ul>
        <?php while($s = $sesiones->fetch_assoc()): ?>
            <li><?php echo $s['fecha'] . " - " . $s['tema']; ?></li>
        <?php endwhile; ?>
    </ul>

    <a href="marcar.php">Marcar asistencia</a>
    <br>
    <a href="reporte.php">Generar reporte PDF</a>
    <br>
</body>
</html>
