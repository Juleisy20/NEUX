<?php
require '../include/conexion.php';

$fecha = $_GET['fecha'];

$horas = [
    "13:00",
    "13:30",
    "14:00",
    "14:30",
    "15:00",
    "15:30",
    "16:00",
    "16:30",
    "17:00",
    "17:30",
    "18:00",
    "18:30",
    "19:00",
    "19:30",
    "20:00",
    "20:30",
    "21:00",
    "21:30",
    "22:00",
    "22:30",
    "23:00",
    "23:30",
    "00:00",
    "00:30"
];

$disponibles = [];

foreach ($horas as $hora) {
    $stmt = $conn->prepare("SELECT COUNT(*) total FROM reservas WHERE fecha=? AND hora=?");
    $stmt->bind_param("ss", $fecha, $hora);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();

    if ($r['total'] < 10) {
        $disponibles[] = $hora;
    }
}

echo json_encode($disponibles);
