<?php
require_once __DIR__ . '/../lib/FPDF/fpdf.php';
require_once __DIR__ . '/../lib/FPDFCODE/LIBRERIA PHPQRCODE/phpqrcode/phpqrcode/qrlib.php';


function generarPDFReserva($d)
{
    $lang = $d['lang'] ?? 'es';
    $translations = [
        'es' => [
            'title' => 'RESERVA CONFIRMADA',
            'subtitle' => 'Una experiencia gastronomica exclusiva',
            'name' => 'Nombre',
            'date' => 'Fecha',
            'time' => 'Hora',
            'people' => 'Personas',
            'zone' => 'Zona',
            'code' => 'COD de confirmacion',
            'footer' => "Le esperamos para vivir una velada unica en NEUX.\n\nPresente este documento a su llegada.",
            'qr' => 'Escanea el QR para descubrir nuestra carta',
            'signature' => 'Chef Ejecutivo - NEUX'
        ],
        'en' => [
            'title' => 'BOOKING CONFIRMED',
            'subtitle' => 'An exclusive gastronomic experience',
            'name' => 'Name',
            'date' => 'Date',
            'time' => 'Time',
            'people' => 'Guests',
            'zone' => 'Area',
            'code' => 'Confirmation code',
            'footer' => "We look forward to hosting you at NEUX.\n\nPlease present this document on arrival.",
            'qr' => 'Scan the QR to see our menu',
            'signature' => 'Executive Chef - NEUX'
        ],
        'pt' => [
            'title' => 'RESERVA CONFIRMADA',
            'subtitle' => 'Uma experiência gastronómica exclusiva',
            'name' => 'Nome',
            'date' => 'Data',
            'time' => 'Hora',
            'people' => 'Pessoas',
            'zone' => 'Zona',
            'code' => 'Código de confirmação',
            'footer' => "Esperamos por si na NEUX.\n\nApresente este documento na chegada.",
            'qr' => 'Digitalize o QR para ver o nosso menu',
            'signature' => 'Chef Executivo - NEUX'
        ]
    ];
    $t = $translations[$lang] ?? $translations['es'];

    // ================================
    // GENERAR NUMERO DE RESERVA
    // ================================
    require __DIR__ . '/../include/conexion.php';

    $year = date("Y");

    $result = $conn->query("SELECT COUNT(*) as total FROM reservas WHERE YEAR(fecha) = $year");
    $row = $result->fetch_assoc();
    $numero = str_pad($row['total'], 5, "0", STR_PAD_LEFT);

    $codigoReserva = "NEUX-$year-$numero";

    // ================================
    // GENERAR QR HACIA CARTA (local XAMPP o VPS)
    // ================================
    /* ---------------- URL base robusta (local y remoto) ---------------- */

    $host = $_SERVER['HTTP_HOST'] ?? 'neuxeventos.com';
    $scheme = 'http';
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        $scheme = 'https';
    } elseif (!empty($_SERVER['REQUEST_SCHEME'])) {
        $scheme = $_SERVER['REQUEST_SCHEME'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) { // detrás de proxy
        $scheme = $_SERVER['HTTP_X_FORWARDED_PROTO'];
    }

    /* ---------- Puerto (solo si no es el estándar) -------------------*/
    $port = '';
    if (!empty($_SERVER['SERVER_PORT']) && !in_array($_SERVER['SERVER_PORT'], ['80', '443'])) {
        $port = ':' . $_SERVER['SERVER_PORT'];
    }

    /* ---------- Detectar entorno local por IP/host -------------------*/
    $isLocal = in_array($host, ['localhost', '127.0.0.1'])
        || strpos($host, '192.168.') === 0
        || strpos($host, '10.') === 0;

    /* ---------- Prefijo de la app en local (ajústalo si la carpeta raíz cambia) -------------------*/
    $localPrefix = '/NEUX';

    $path = ($isLocal ? $localPrefix : '') . '/app/views/carta.php';

    /* ---------- QR: abre carta.php con código de reserva e idioma, válido en local y remoto ---------- */
    $qrText = "{$scheme}://{$host}{$port}{$path}?code={$codigoReserva}&lang={$lang}";

    /* ---------- Ruta QR (crea carpeta si no existe) ---------- */
    $qrDir = __DIR__ . '/../../public/uploads/pdf/qr/';
    if (!is_dir($qrDir)) {
        @mkdir($qrDir, 0777, true);
    }
    $qrPath = $qrDir . 'qr_' . time() . '.png';

    /* ---------- Fallback si GD no está disponible (ImageCreate undefined): usar Google Chart ---------- */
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

    // Fondo crema elegante
    $pdf->SetFillColor(245, 240, 230);
    $pdf->Rect(0, 0, 210, 297, 'F');

    // Marco dorado exterior
    $pdf->SetDrawColor(201, 162, 63);
    $pdf->SetLineWidth(1.5);
    $pdf->Rect(15, 15, 180, 267);

    // Marco interior fino
    $pdf->SetLineWidth(0.5);
    $pdf->Rect(20, 20, 170, 257);

    // ================================
    // MONOGRAMA (INICIAL GIGANTE)
    // ================================
    $inicial = strtoupper(substr($d['nombre'], 0, 1));

    $pdf->SetFont('Times', 'B', 120);
    $pdf->SetTextColor(230, 220, 200);
    $pdf->SetXY(0, 90);
    $pdf->Cell(210, 40, $inicial, 0, 0, 'C');

    // ================================
    // LOGO
    // ================================
    $logo = __DIR__ . '/../../public/assets/image/LogoNombre.png';
    if (file_exists($logo)) {
        $pdf->Image($logo, 75, 35, 60);
    }

    $pdf->Ln(90);

    // ================================
    // TITULO
    // ================================
    $pdf->SetFont('Times', 'B', 24);
    $pdf->SetTextColor(80, 60, 40);
    $pdf->Cell(0, 12, utf8_decode($t['title']), 0, 1, 'C');

    $pdf->Ln(5);

    $pdf->SetFont('Times', 'I', 12);
    $pdf->Cell(0, 8, utf8_decode($t['subtitle']), 0, 1, 'C');

    $pdf->Ln(15);

    // Línea dorada
    $pdf->SetDrawColor(201, 162, 63);
    $pdf->SetLineWidth(0.8);
    $pdf->Line(50, 140, 160, 140);

    $pdf->Ln(20);

    // ================================
    // DATOS RESERVA
    // ================================
    $pdf->SetFont('Times', '', 14);
    $pdf->SetTextColor(60, 50, 40);

    $pdf->Cell(0, 10, utf8_decode("{$t['name']}: {$d['nombre']}"), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode("{$t['date']}: {$d['fecha']}"), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode("{$t['time']}: {$d['hora']}"), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode("{$t['people']}: {$d['personas']}"), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode("{$t['zone']}: {$d['zona']}"), 0, 1, 'C');


    $pdf->Ln(10);

    // Codigo unico
    $pdf->SetFont('Times', 'B', 12);
    $pdf->SetTextColor(201, 162, 63);
    $pdf->Cell(0, 10, utf8_decode("{$t['code']}: $codigoReserva"), 0, 1, 'C');

    $pdf->Ln(15);

    $pdf->SetFont('Times', 'I', 11);
    $pdf->SetTextColor(90, 80, 70);
    $pdf->MultiCell(
        0,
        8,
        utf8_decode($t['footer']),
        0,
        'C'
    );

    // ================================
    // QR
    // ================================
    if (file_exists($qrPath)) {
        $pdf->Image($qrPath, 80, 210, 50);
    }

    $pdf->SetXY(0, 260);
    $pdf->SetFont('Times', '', 10);
    $pdf->SetTextColor(120, 100, 80);
    $pdf->Cell(0, 10, utf8_decode($t['qr']), 0, 1, 'C');

    // ================================
    // FIRMA DIGITAL
    // ================================
    $pdf->SetXY(0, 275);
    $pdf->SetFont('Times', 'I', 11);
    $pdf->SetTextColor(80, 60, 40);
    $pdf->Cell(0, 10, utf8_decode($t['signature']), 0, 1, 'C');

    // ================================
    // GUARDAR
    // ================================
    $ruta = __DIR__ . '/../../public/uploads/pdf/reservas/reserva_' . time() . '.pdf';
    $pdf->Output('F', $ruta);

    return $ruta;
}
