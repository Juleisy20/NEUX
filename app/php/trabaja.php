<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../include/conexion.php";
require_once __DIR__ . "/../../vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mensaje_ok = "";
$error = "";

/* ================= PROCESAR FORMULARIO ================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($_SESSION['trabaja_enviado'])) {

  $_SESSION['trabaja_enviado'] = true;

  $nombre   = trim($_POST['nombre'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $telefono = trim($_POST['telefono'] ?? '');
  $mensaje  = trim($_POST['mensaje'] ?? '');
  $lang     = $_POST['lang'] ?? 'es';

  $txt = [
    'es' => [
      'subject' => 'Hemos recibido tu candidatura | NEUX',
      'thanks' => '¡Gracias por tu interés en NEUX!',
      'hi' => 'Hola',
      'p1' => 'Hemos recibido correctamente tu candidatura.',
      'p2' => 'Si tu perfil encaja con nuestro equipo, nos pondremos en contacto contigo.',
      'team' => 'Equipo NEUX'
    ],
    'en' => [
      'subject' => 'We received your application | NEUX',
      'thanks' => 'Thank you for your interest in NEUX!',
      'hi' => 'Hi',
      'p1' => 'We have received your application.',
      'p2' => 'If your profile fits our team, we will contact you.',
      'team' => 'NEUX Team'
    ],
    'pt' => [
      'subject' => 'Recebemos a sua candidatura | NEUX',
      'thanks' => 'Obrigado pelo seu interesse na NEUX!',
      'hi' => 'Olá',
      'p1' => 'Recebemos a sua candidatura.',
      'p2' => 'Se o seu perfil encaixar, entraremos em contacto consigo.',
      'team' => 'Equipa NEUX'
    ]
  ];
  $t = $txt[$lang] ?? $txt['es'];

  /* ================= SUBIR CV ================= */

  $cv_nombre = null;

  if (!empty($_FILES['cv']['name']) && $_FILES['cv']['error'] === 0) {

    $directorio = __DIR__ . "/../../public/uploads/pdf/cvs/";

    $extension = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
    $mime      = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['cv']['tmp_name']);

    if ($extension !== 'pdf' || $mime !== 'application/pdf') {
      $error = " Solo se permiten archivos PDF.";
    }

    if (!$error) {
      if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
      }

      $cv_nombre = time() . "_" . basename($_FILES['cv']['name']);
      $ruta = $directorio . $cv_nombre;

      if (!move_uploaded_file($_FILES['cv']['tmp_name'], $ruta)) {
        $error = " Error al subir el CV.";
      }
    }
  }

  /* ================= INSERTAR EN LA BBDD ================= */

  if (!$error) {
    $sql = "INSERT INTO trabaja_con_nosotros 
            (nombre, email, telefono, mensaje, cv)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nombre, $email, $telefono, $mensaje, $cv_nombre);
    $stmt->execute();
    $stmt->close();
  }

  /* ================= CORREO ================= */

  if (!$error) {

    $mail = new PHPMailer(true);

    try {
      $mail->isSMTP();
      $mail->Host       = 'smtp.gmail.com';
      $mail->SMTPAuth   = true;
      $mail->Username   = 'juleisyrossetterm1smr@gmail.com';
      $mail->Password   = 'muzjnuiygpzyzqlm';
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port       = 587;

      $mail->CharSet  = 'UTF-8';
      $mail->Encoding = 'base64';

      $mail->setFrom('juleisyrossetterm1smr@gmail.com', 'NEUX Restaurant');
      $mail->addAddress($email, $nombre);

      $mail->isHTML(true);
      $mail->Subject = $t['subject'];

      $mail->Body = "
        <div style='font-family:Arial; background:#0b0b0b; color:white; padding:40px'>
          <div style='max-width:600px; margin:auto'>
            <h2 style='color:#c9a23f; text-align:center;'>{$t['thanks']}</h2>
            <p>{$t['hi']} <strong>$nombre</strong>,</p>
            <p>{$t['p1']}</p>
            <p>{$t['p2']}</p>
            <br>
            <p style='color:#c9a23f;'>{$t['team']}</p>
          </div>
        </div>
      ";

      $mail->send();

      header("Location: trabaja.php?ok=1");
      exit;
    } catch (Exception $e) {
      $error = " Error al enviar el correo.";
    }
  }
}

/* ================= MENSAJE ================= */

if (isset($_GET['ok'])) {
  $mensaje_ok = "✔ Hemos recibido tu candidatura correctamente.";
  unset($_SESSION['trabaja_enviado']);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title> TRABAJA CON NOSOTROS | NEUX</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../public/assets/css/estilo.css">
</head>

<body>

  <header class="navbar">
    <img src="../../public/assets/image/LogoNombre.png" class="logo" alt="NEUX">
    <nav>
      <a data-i18n-key="nav.home" href="../../public/index.php">INICIO</a>
      <a data-i18n-key="nav.gastro" href="../views/gastronomia.php">GASTRONOMÍA</a>
      <a data-i18n-key="nav.cocktail" href="../views/cocteleria.php">COCTELERÍA</a>
      <a data-i18n-key="nav.reservas" href="../views/reservas.php">RESERVAS</a>
      <a data-i18n-key="nav.eventos" href="../views/eventos.php">EVENTOS</a>
      <a data-i18n-key="nav.trabaja" href="../php/trabaja.php">TRABAJA CON NOSOTROS</a>
      <div class="nav-actions">
        <div class="lang-switch">
          <button class="lang-button" aria-haspopup="true" aria-expanded="false">
            <span class="lang-current">Español</span>
          </button>
          <div class="lang-menu" role="menu">
            <label class="lang-option" role="menuitem">
              <input type="radio" name="lang" value="es" checked>
              <span>Español</span>
            </label>
            <label class="lang-option" role="menuitem">
              <input type="radio" name="lang" value="en">
              <span>Inglés</span>
            </label>
            <label class="lang-option" role="menuitem">
              <input type="radio" name="lang" value="pt">
              <span>Portugués</span>
            </label>
          </div>
        </div>
        <button id="audio-toggle" class="audio-toggle" aria-pressed="false">Audio apagado</button>
      </div>
    </nav>
  </header>

  <section class="trabaja">

    <div class="trabaja-container">
      <div class="trabaja-texto">
        <h2 data-i18n-key="home.work.title">Trabaja con nosotros</h2>
        <strong data-i18n-key="home.work.lead">Tu talento es el ingrediente que nos falta.</strong>
        <p data-i18n-key="home.work.p">
          En NEUX buscamos personas apasionadas por la gastronomía,
          el servicio y la excelencia.
          Déjanos tu candidatura y forma parte de una experiencia única.
        </p>
      </div>
    </div>

    <?php if ($mensaje_ok): ?>
      <p style="color:#c9a23f; text-align:center; margin-top:40px;" data-i18n-key="trabaja.ok">
        <?= $mensaje_ok ?>
      </p>
    <?php endif; ?>

    <?php if ($error): ?>
      <p style="color:red; text-align:center;">
        <?= $error ?>
      </p>
    <?php endif; ?>

    <form class="form-trabaja" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="lang" value="es">
      <input type="text" name="nombre" placeholder="Nombre completo" data-i18n-placeholder="trabaja.nombre" data-i18n-aria="trabaja.nombre" data-i18n-announce="trabaja.nombre" data-announce="Nombre completo" required>
      <input type="email" name="email" placeholder="Email" data-i18n-placeholder="trabaja.email" data-i18n-aria="trabaja.email" data-i18n-announce="trabaja.email" data-announce="Correo electrónico" required>
      <input type="text" name="telefono" placeholder="Teléfono" data-i18n-placeholder="trabaja.telefono" data-i18n-aria="trabaja.telefono" data-i18n-announce="trabaja.telefono" data-announce="Teléfono">
      <textarea name="mensaje" placeholder="Cuéntanos sobre ti" data-i18n-placeholder="trabaja.mensaje" data-i18n-aria="trabaja.mensaje" data-i18n-announce="trabaja.mensaje" data-announce="Mensaje sobre ti"></textarea>
      <label for="cv" data-i18n-key="trabaja.cv">Subir currículum PDF</label>
      <input id="cv" type="file" name="cv" accept="application/pdf" data-i18n-aria="trabaja.cv" data-i18n-announce="trabaja.cv" data-announce="Subir currículum PDF">
      <button type="submit" data-i18n-key="home.work.cta">Enviar candidatura</button>
    </form>

  </section>

  <script src="../../public/js/idiomas.js"></script>
  <script src="../../public/js/accesibilidad.js"></script>
</body>
</html>
