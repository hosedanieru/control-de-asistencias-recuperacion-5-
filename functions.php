<?php
function getAlumnos($conn) {
    $sql = "SELECT * FROM alumnos";
    return $conn->query($sql);
}

function getSesiones($conn) {
    $sql = "SELECT * FROM sesiones";
    return $conn->query($sql);
}

function marcarAsistencia($conn, $alumno_id, $sesion_id, $presente) {
    $sql = "INSERT INTO asistencias (alumno_id, sesion_id, presente) 
            VALUES ($alumno_id, $sesion_id, $presente)";
    return $conn->query($sql);
}
?>
