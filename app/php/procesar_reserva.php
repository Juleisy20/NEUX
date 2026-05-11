<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../include/conexion.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/generar_pdf_reserva.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $lang     = $_POST['lang'] ?? 'es';
    $nombre   = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $email    = trim($_POST['email']);
    $personas = intval($_POST['personas'] ?? 0);
    $fecha    = $_POST['fecha'] ?? '';
    $hora     = $_POST['hora'] ?? '';
    $zona     = $_POST['zona'] ?? '';

    $txt = [
        'es' => [
            'subject' => 'Confirmación de reserva - NEUX',
            'title' => 'Reserva confirmada',
            'hi' => 'Hola',
            'p1' => 'Tu reserva ha sido registrada correctamente.',
            'p2' => 'Adjuntamos el PDF con los detalles.',
            'team' => 'Equipo NEUX',
            'fecha' => 'Fecha',
            'hora' => 'Hora',
            'personas' => 'Personas',
            'zona' => 'Zona'
        ],
        'en' => [
            'subject' => 'Booking confirmation - NEUX',
            'title' => 'Booking confirmed',
            'hi' => 'Hi',
            'p1' => 'Your booking has been registered successfully.',
            'p2' => 'We attach the PDF with the details.',
            'team' => 'NEUX Team',
            'fecha' => 'Date',
            'hora' => 'Time',
            'personas' => 'Guests',
            'zona' => 'Area'
        ],
        'pt' => [
            'subject' => 'Confirmação de reserva - NEUX',
            'title' => 'Reserva confirmada',
            'hi' => 'Olá',
            'p1' => 'A sua reserva foi registada com sucesso.',
            'p2' => 'Anexamos o PDF com os detalhes.',
            'team' => 'Equipa NEUX',
            'fecha' => 'Data',
            'hora' => 'Hora',
            'personas' => 'Pessoas',
            'zona' => 'Zona'
        ]
    ];
    $t = $txt[$lang] ?? $txt['es'];

    // Inserción en BD
    $stmt = $conn->prepare("
        INSERT INTO reservas (nombre, telefono, email, personas, fecha, hora, zona)
        VALUES (?,?,?,?,?,?,?)
    ");
    $stmt->bind_param("sssisss", $nombre, $telefono, $email, $personas, $fecha, $hora, $zona);
    $stmt->execute();
    $stmt->close();

    // Generar PDF
    $rutaPDF = generarPDFReserva([
        'nombre'   => $nombre,
        'email'    => $email,
        'telefono' => $telefono,
        'fecha'    => $fecha,
        'hora'     => $hora,
        'personas' => $personas,
        'zona'     => $zona,
        'lang'     => $lang
    ]);

    // Enviar correo
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'juleisyrossetterm1smr@gmail.com';
        $mail->Password   = 'uxqglljfntdepdfz';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('juleisyrossetterm1smr@gmail.com', 'NEUX');
        $mail->addAddress($email, $nombre);
        $mail->isHTML(true);
        $mail->Subject = $t['subject'];

        $mail->Body = "
        <div style='background:#0b0b0b;color:white;font-family:Arial;padding:30px'>
            <h2 style='color:#c9a23f'>{$t['title']}</h2>
            <p>{$t['hi']} <strong>$nombre</strong>,</p>
            <p>{$t['p1']}</p>
            <ul>
                <li><b>{$t['fecha']}:</b> $fecha</li>
                <li><b>{$t['hora']}:</b> $hora</li>
                <li><b>{$t['personas']}:</b> $personas</li>
                <li><b>{$t['zona']}:</b> $zona</li>
            </ul>
            <p>{$t['p2']}</p>
            <p style='color:#c9a23f'><b>{$t['team']}</b></p>
        </div>
        ";

        $mail->addAttachment($rutaPDF);
        $mail->send();
    } catch (Exception $e) {
        echo "Error al enviar correo: {$mail->ErrorInfo}";
    }

    header("Location: ../views/reservas.php?ok=1");
    exit;
}
