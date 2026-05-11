<?php
require_once __DIR__ . '/../include/conexion.php';
require_once __DIR__ . '/../lib/FPDF/fpdf.php';
require_once __DIR__ . '/../lib/FPDFCODE/LIBRERIA PHPQRCODE/phpqrcode/phpqrcode/qrlib.php';

function generarPDFEvento($d)
{
    global $conn;
    $lang = $d['lang'] ?? 'es';
    $translations = [
        'es' => [
            'title' => 'CONFIRMACIÓN DE EVENTO',
            'name' => 'Nombre',
            'email' => 'Email',
            'phone' => 'Teléfono',
            'date' => 'Fecha del evento',
            'type' => 'Tipo de evento',
            'footer' => 'Gracias por confiar en NEUX - Experiencias exclusivas'
        ],
        'en' => [
            'title' => 'EVENT CONFIRMATION',
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'date' => 'Event date',
            'type' => 'Event type',
            'footer' => 'Thank you for trusting NEUX - Exclusive experiences'
        ],
        'pt' => [
            'title' => 'CONFIRMAÇÃO DE EVENTO',
            'name' => 'Nome',
            'email' => 'E-mail',
            'phone' => 'Telefone',
            'date' => 'Data do evento',
            'type' => 'Tipo de evento',
            'footer' => 'Obrigado por confiar na NEUX - Experiências exclusivas'
        ]
    ];
    $t = $translations[$lang] ?? $translations['es'];

    // ================================
    // GENERAR NUMERO DE EVENTO
    // ================================
    $year = date("Y");

    $result = $conn->query("SELECT COUNT(*) as total FROM eventos WHERE YEAR(fecha_evento) = $year");
    $row = $result->fetch_assoc();
    $numero = str_pad($row['total'] + 1, 5, "0", STR_PAD_LEFT);

    $codigoEvento = "EVT-NEUX-$year-$numero";

    // ================================
    // GENERAR QR
    // ================================
    // QR: contiene solo el código de evento (visible en cualquier entorno)
    $qrText = $codigoEvento;
    // Crear carpeta si no existe
    $qrDir = __DIR__ . '/../../public/uploads/pdf/qr/';
    if (!is_dir($qrDir)) {
        @mkdir($qrDir, 0777, true);
    }
    $qrPath = $qrDir . 'qr_evento_' . time() . '.png';
    if (function_exists('imagecreatetruecolor') && function_exists('imagecreate')) {
        QRcode::png($qrText, $qrPath, QR_ECLEVEL_H, 6);
    } else {
        $url = 'https://chart.googleapis.com/chart?chs=240x240&cht=qr&chld=H|1&chl=' . urlencode($qrText);
        $png = @file_get_contents($url);
        if ($png !== false) {
            file_put_contents($qrPath, $png);
        }
    }

    // ================================
    // CREAR PDF
    // ================================
    $pdf = new FPDF();
    $pdf->AddPage();

    // Fondo
    $pdf->SetFillColor(245, 240, 230);
    $pdf->Rect(0, 0, 210, 297, 'F');

    // Marco exterior
    $pdf->SetDrawColor(201, 162, 63);
    $pdf->SetLineWidth(1.5);
    $pdf->Rect(15, 15, 180, 267);

    // Marco interior
    $pdf->SetLineWidth(0.5);
    $pdf->Rect(20, 20, 170, 257);

    // ================================
    // LOGO (CORREGIDO)
    // ================================
    $logoPath = __DIR__ . '/../../public/assets/image/LogoNombre.png';
    if (file_exists($logoPath)) {
        $pdf->Image($logoPath, 85, 25, 40);
    }

    // ================================
    // MONOGRAMA
    // ================================
    $inicial = strtoupper(substr($d['nombre'], 0, 1));

    $pdf->SetFont('Times', 'B', 100);
    $pdf->SetTextColor(230, 225, 210);
    $pdf->SetXY(60, 80);
    $pdf->Cell(90, 50, $inicial, 0, 0, 'C');

    // ================================
    // TITULO
    // ================================
    $pdf->SetFont('Times', 'B', 26);
    $pdf->SetTextColor(201, 162, 63);
    $pdf->SetXY(0, 90);
    $pdf->Cell(210, 10, utf8_decode($t['title']), 0, 1, 'C');

    // ================================
    // DATOS
    // ================================
    $pdf->SetFont('Times', '', 14);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(40, 120);

    $pdf->Cell(0, 10, utf8_decode("{$t['name']}: " . $d['nombre']), 0, 1);
    $pdf->SetX(40);
    $pdf->Cell(0, 10, utf8_decode("{$t['email']}: " . $d['email']), 0, 1);
    $pdf->SetX(40);
    $pdf->Cell(0, 10, utf8_decode("{$t['phone']}: " . $d['telefono']), 0, 1);
    $pdf->SetX(40);
    $pdf->Cell(0, 10, utf8_decode("{$t['date']}: " . $d['fecha_evento']), 0, 1);
    $pdf->SetX(40);
    $pdf->Cell(0, 10, utf8_decode("{$t['type']}: " . $d['tipo_evento']), 0, 1);

    // ================================
    // CODIGO EVENTO
    // ================================
    $pdf->SetFont('Times', 'B', 16);
    $pdf->SetTextColor(201, 162, 63);
    $pdf->SetXY(0, 200);
    $pdf->Cell(210, 10, $codigoEvento, 0, 1, 'C');

    if (file_exists($qrPath)) {
        $pdf->Image($qrPath, 90, 215, 30);
    }

    // Footer
    $pdf->SetFont('Times', 'I', 10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->SetXY(0, 270);
    $pdf->Cell(210, 10, utf8_decode($t['footer']), 0, 0, 'C');

    // ================================
    // GUARDAR PDF
    // ================================
    $ruta = __DIR__ . '/../../public/uploads/pdf/eventos/evento_' . time() . '.pdf';
    $pdf->Output('F', $ruta);

    return $ruta;
}
