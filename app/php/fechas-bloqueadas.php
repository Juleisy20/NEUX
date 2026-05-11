<?php
require '../include/conexion.php';

$fechas = [];

$res = $conn->query("
  SELECT fecha, COUNT(*) total
  FROM reservas
  GROUP BY fecha
  HAVING total >= 240
");

while ($row = $res->fetch_assoc()) {
  $fechas[] = $row['fecha'];
}

echo json_encode($fechas);
