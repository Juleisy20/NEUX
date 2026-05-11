<?php
require '../include/conexion.php';
require '../lib/FPDF/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Título
$pdf->Cell(0, 10, utf8_decode("Listado de Eventos - NEUX"), 0, 1, 'C');
$pdf->Ln(5);

// Cabecera
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(201, 162, 63);
$pdf->SetTextColor(255, 255, 255);

$pdf->Cell(35, 8, "Nombre", 1, 0, 'C', true);
$pdf->Cell(40, 8, "Email", 1, 0, 'C', true);
$pdf->Cell(30, 8, "Telefono", 1, 0, 'C', true);
$pdf->Cell(35, 8, "Fecha", 1, 0, 'C', true);
$pdf->Cell(50, 8, "Tipo Evento", 1, 1, 'C', true);

// Restaurar texto
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 9);

$res = $conn->query("SELECT * FROM eventos ORDER BY fecha_evento DESC");

while ($r = $res->fetch_assoc()) {

    $pdf->Cell(35, 8, utf8_decode($r['nombre']), 1);
    $pdf->Cell(40, 8, utf8_decode($r['email']), 1);
    $pdf->Cell(30, 8, utf8_decode($r['telefono']), 1);
    $pdf->Cell(35, 8, utf8_decode($r['fecha_evento']), 1);
    $pdf->Cell(50, 8, utf8_decode($r['tipo_evento']), 1);
    $pdf->Ln();
}

$pdf->Output("eventos_neux.pdf", "I");
?>