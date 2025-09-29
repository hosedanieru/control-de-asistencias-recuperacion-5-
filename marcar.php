<?php
include "config.php";
include "functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alumno_id = $_POST['alumno'];
    $sesion_id = $_POST['sesion'];
    $presente = isset($_POST['presente']) ? 1 : 0;

    marcarAsistencia($conn, $alumno_id, $sesion_id, $presente);
    echo "✅ Asistencia registrada<br><a href='index.php'>Volver</a>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Marcar asistencia</title>
</head>
<body>
    <h2>Marcar asistencia</h2>
    <form method="POST">
        <label>Alumno:</label>
        <select name="alumno">
            <?php $alumnos = getAlumnos($conn); 
            while($a = $alumnos->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>"><?= $a['nombre'] ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Sesión:</label>
        <select name="sesion">
            <?php $sesiones = getSesiones($conn); 
            while($s = $sesiones->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>"><?= $s['fecha'] ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Presente:</label>
        <input type="checkbox" name="presente"><br><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
