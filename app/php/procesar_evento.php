<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../include/conexion.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/generar_pdf_evento.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitizar datos
    $nombre       = htmlspecialchars($_POST['nombre']);
    $apellidos    = htmlspecialchars($_POST['apellidos']);
    $telefono     = htmlspecialchars($_POST['telefono']);
    $email        = htmlspecialchars($_POST['email']);
    $tipo_evento  = htmlspecialchars($_POST['tipo_evento']);
    $fecha_evento = htmlspecialchars($_POST['fecha_evento']);
    $lugar        = htmlspecialchars($_POST['lugar']);
    $hora_evento  = htmlspecialchars($_POST['hora_evento']);
    $personas     = htmlspecialchars($_POST['personas']);
    $exclusivo    = isset($_POST['exclusivo']) ? $t['exclusivo_si'] : $t['exclusivo_no'];
    $mensaje      = htmlspecialchars($_POST['mensaje']);
    $lang         = $_POST['lang'] ?? 'es';

    $txt = [
        'es' => [
            'subject' => 'Confirmación de solicitud de evento - NEUX',
            'hi' => 'Hola',
            'received' => 'Hemos recibido tu solicitud de evento para el día',
            'followup' => 'Nuestro equipo se pondrá en contacto contigo en las próximas 24 horas.',
            'team' => 'Equipo NEUX',
            'heading' => 'Solicitud recibida',
            'exclusivo_si' => 'Sí',
            'exclusivo_no' => 'No'
        ],
        'en' => [
            'subject' => 'Event request confirmation - NEUX',
            'hi' => 'Hi',
            'received' => 'We have received your event request for',
            'followup' => 'Our team will contact you within the next 24 hours.',
            'team' => 'NEUX Team',
            'heading' => 'Request received',
            'exclusivo_si' => 'Yes',
            'exclusivo_no' => 'No'
        ],
        'pt' => [
            'subject' => 'Confirmação do pedido de evento - NEUX',
            'hi' => 'Olá',
            'received' => 'Recebemos o seu pedido de evento para',
            'followup' => 'A nossa equipa entrará em contacto consigo nas próximas 24 horas.',
            'team' => 'Equipa NEUX',
            'heading' => 'Pedido recebido',
            'exclusivo_si' => 'Sim',
            'exclusivo_no' => 'Não'
        ]
    ];
    $t = $txt[$lang] ?? $txt['es'];

    // Insertar en BD
    $stmt = $conn->prepare("
        INSERT INTO eventos 
        (nombre, apellidos, email, telefono, fecha_evento, lugar, hora_evento, personas, tipo_evento, exclusivo, mensaje)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "sssssssssss",
        $nombre,
        $apellidos,
        $email,
        $telefono,
        $fecha_evento,
        $lugar,
        $hora_evento,
        $personas,
        $tipo_evento,
        $exclusivo,
        $mensaje
    );

    $stmt->execute();
    $id_evento = $stmt->insert_id;
    $stmt->close();

    // Generar PDF
    $rutaPDF = generarPDFEvento([
        'id'           => $id_evento,
        'nombre'       => $nombre,
        'apellidos'    => $apellidos,
        'email'        => $email,
        'telefono'     => $telefono,
        'fecha_evento' => $fecha_evento,
        'lugar'        => $lugar,
        'hora_evento'  => $hora_evento,
        'personas'     => $personas,
        'tipo_evento'  => $tipo_evento,
        'exclusivo'    => $exclusivo,
        'mensaje'      => $mensaje,
        'lang'         => $lang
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

        $mail->setFrom('juleisyrossetterm1smr@gmail.com', 'NEUX Eventos');
        $mail->addAddress($email, $nombre);

        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $t['subject'];

        $mail->Body = "
        <div style='font-family:Arial;background:#0b0b0b;color:white;padding:30px'>
            <h2 style='color:#c9a23f'>{$t['heading']}</h2>
            <p>{$t['hi']} <strong>$nombre</strong>,</p>
            <p>{$t['received']} <strong>$fecha_evento</strong>.</p>
            <p>{$t['followup']}</p>
            <p style='margin-top:20px;color:#c9a23f'><strong>{$t['team']}</strong></p>
        </div>
        ";

        $mail->addAttachment($rutaPDF);
        $mail->send();
    } catch (Exception $e) {
        error_log("Error al enviar correo: " . $mail->ErrorInfo);
    }

    header("Location: ../views/eventos.php?ok=1");
    exit;
}
