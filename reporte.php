<?php
include "config.php";
require "fpdf/fpdf.php";

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Reporte de Asistencia",0,1,'C');

$sql = "SELECT a.nombre, COUNT(*) as faltas
        FROM asistencias asi
        JOIN alumnos a ON asi.alumno_id = a.id
        WHERE asi.presente = 0
        GROUP BY a.nombre";
$result = $conn->query($sql);

$pdf->SetFont('Arial','',12);
while($row = $result->fetch_assoc()){
    $pdf->Cell(0,10,$row['nombre'].": ".$row['faltas']." faltas",0,1);
}

$pdf->Output();
?>
