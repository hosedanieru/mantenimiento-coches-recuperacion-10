<?php
require('fpdf/fpdf.php');
include 'config.php';
include 'functions.php';

$servicios = obtenerServicios($conexion);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'Historial de Mantenimiento',0,1,'C');

$pdf->SetFont('Arial','B',10);
$pdf->Cell(25,10,'Placa',1);
$pdf->Cell(40,10,'Vehiculo',1);
$pdf->Cell(40,10,'Servicio',1);
$pdf->Cell(25,10,'Costo',1);
$pdf->Cell(25,10,'Km',1);
$pdf->Cell(25,10,'Fecha',1);
$pdf->Ln();

$pdf->SetFont('Arial','',9);
while($row = $servicios->fetch_assoc()){
    $pdf->Cell(25,10,$row['placa'],1);
    $pdf->Cell(40,10,$row['marca'].' '.$row['modelo'],1);
    $pdf->Cell(40,10,$row['tipo_servicio'],1);
    $pdf->Cell(25,10,'$'.$row['costo'],1);
    $pdf->Cell(25,10,$row['kilometraje'].' km',1);
    $pdf->Cell(25,10,$row['fecha'],1);
    $pdf->Ln();
}

$pdf->Output();
?>
