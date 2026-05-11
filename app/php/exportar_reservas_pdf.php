<?php
require '../include/conexion.php';
require '../../vendor/autoload.php';
require '../lib/FPDF/fpdf.php';


use FPDF;

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 10);

$html = "<h1>Reservas NEUX</h1><table border='1' cellpadding='5'>
<tr><th>Nombre</th><th>Fecha</th><th>Hora</th><th>Personas</th><th>Zona</th></tr>";

$res = $conn->query("SELECT * FROM reservas ORDER BY fecha DESC");

while ($r = $res->fetch_assoc()) {
  $html .= "
    <tr>
      <td>{$r['nombre']}</td>
      <td>{$r['fecha']}</td>
      <td>{$r['hora']}</td>
      <td>{$r['personas']}</td>
      <td>{$r['zona']}</td>
    </tr>";
}

$html .= "</table>";
/*$pdf->writeHTML($html); */
$pdf->Output("reservas_neux.pdf", "I");
