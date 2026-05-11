<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title> EVENTOS | NEUX</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../public/assets/css/estilo.css">
  <?php include __DIR__ . '/../include/conexion.php'; ?>
</head>

<body>
  <a class="skip-link" href="#contenido">Saltar al contenido principal</a> <!-- ADAPTACION -->

  <header class="navbar">
    <img src="../../public/assets/image/Nombre.png" class="logo" alt="NEUX">
    <nav>
      <a data-i18n-key="nav.home" href="../../public/index.php">INICIO</a>
      <a data-i18n-key="nav.gastro" href="./gastronomia.php">GASTRONOMÍA</a>
      <a data-i18n-key="nav.cocktail" href="./cocteleria.php">COCTELERÍA</a>
      <a data-i18n-key="nav.reservas" href="./reservas.php">RESERVAS</a>
      <a data-i18n-key="nav.eventos" href="./eventos.php">EVENTOS</a>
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

    <?php if (isset($_GET['ok'])): ?>
    <div class="notificacion-exito" id="notificacion" aria-live="polite" data-i18n-key="eventos.exito"> <!-- ADAPTACION -->
      La reserva de tu evento ha sido realizada con éxito. Revisa tu correo electrónico.
    </div>
  <?php endif; ?>



  <!-- FORMULARIO -->
  <section id="contenido" class="evento-form-section">

    <section class="hero-evento">
      <video autoplay loop controls aria-label="Video con escenas del evento; sin audio esencial"> <!-- ADAPTACION -->
        <source src="../../public/assets/videos/Evento_Principal.mp4" type="video/mp4">
      </video>
      <div class="overlay">
        <h1 data-i18n-key="cocteles.form.title">CELEBRA TU EVENTO EN NEUX</h1>
        <p data-i18n-key="cocteles.form.sub">Elegancia, exclusividad y experiencia gastronómica premium.</p>
      </div>
    </section>

    <div class="evento-wrapper">

      <form action="../php/procesar_evento.php" method="POST" class="evento-form">
        <input type="hidden" name="lang" value="es">

        <h1 data-i18n-key="cocteles.form.heading"> Solicitud de evento con menú cóctel</h1>
        <p data-i18n-key="cocteles.form.note">Para grupos de menos de 20 personas, contacta directamente <a class=enlace , href="./reservas.php">aquí</a></p>

        <div class="grid-2">
          <div class="campo">
            <label for="nombre" data-i18n-key="eventos.nombre">Nombre</label>
            <input aria-label="Nombre" type="text" id="nombre" name="nombre" data-i18n-placeholder="eventos.nombre" data-i18n-aria="eventos.nombre" data-i18n-announce="eventos.nombre" placeholder="Nombre" required>
          </div>

          <div class="campo">
            <label for="apellidos" data-i18n-key="eventos.apellidos">Apellidos</label>
            <input aria-label="Apellidos" type="text" id="apellidos" name="apellidos" data-i18n-placeholder="eventos.apellidos" data-i18n-aria="eventos.apellidos" data-i18n-announce="eventos.apellidos" placeholder="Apellidos" required>
          </div>
        </div>

        <div class="grid-2">
          <div class="campo">
            <label for="email" data-i18n-key="eventos.email">Email</label>
            <input aria-label="Email" type="email" id="email" name="email" data-i18n-placeholder="eventos.email" data-i18n-aria="eventos.email" data-i18n-announce="eventos.email" placeholder="Email" required>
          </div>

          <div class="campo">
            <label for="telefono" data-i18n-key="eventos.telefono">Teléfono</label>
            <input aria-label="Teléfono" type="tel" id="telefono" name="telefono" data-i18n-placeholder="eventos.telefono" data-i18n-aria="eventos.telefono" data-i18n-announce="eventos.telefono" placeholder="Teléfono" required>
          </div>
        </div>

        <div class="campo full">
          <label for="fecha_evento" data-i18n-key="eventos.fecha">Fecha del evento</label>
          <input aria-label="Fecha del evento" type="date" id="fecha_evento" name="fecha_evento" data-i18n-aria="eventos.fecha" data-i18n-announce="eventos.fecha" required>
        </div>

        <div class="grid-2">
          <div class="campo">
            <label for="LLugar" data-i18n-key="eventos.lugar">Lugar</label>
            <select aria-label="Lugar" id="LLugar" name="LLugar" data-i18n-aria="eventos.lugar" data-i18n-announce="eventos.lugar">
              <option value="" data-i18n-key="eventos.sel">Seleccionar</option>
              <option data-i18n-key="eventos.lugar.rest">En el Restaurante</option>
              <option data-i18n-key="eventos.lugar.ext">En el Exterior - Lugar elegido por el cliente</option>
            </select>
          </div>

          <div class="campo">
            <label for="hora_evento" data-i18n-key="eventos.hora">Hora del evento</label>
            <select aria-label="Hora del evento" id="hora_evento" name="hora_evento" data-i18n-aria="eventos.hora" data-i18n-announce="eventos.hora">
              <option value="" data-i18n-key="eventos.sel">Seleccionar</option>
              <option data-i18n-key="eventos.hora.manana">Mañana</option>
              <option data-i18n-key="eventos.hora.tarde">Tarde</option>
              <option data-i18n-key="eventos.hora.noche">Noche</option>
            </select>
          </div>
        </div>

        <div class="campo">
          <label data-i18n-key="eventos.personas">Número aproximado de personas</label>

          <div class="radio-group">
            <label><input aria-label="Entre 20 y 30 personas" data-i18n-aria="eventos.personas.20" data-i18n-announce="eventos.personas.20" type="radio" name="personas" value="20-30"> <span data-i18n-key="eventos.personas.20">Entre 20 y 30</span></label>
            <label><input aria-label="Entre 31 y 50 personas" data-i18n-aria="eventos.personas.31" data-i18n-announce="eventos.personas.31" type="radio" name="personas" value="31-50"> <span data-i18n-key="eventos.personas.31">Entre 31 y 50</span></label>
            <label><input aria-label="Más de 50 personas" data-i18n-aria="eventos.personas.50" data-i18n-announce="eventos.personas.50" type="radio" name="personas" value="+50"> <span data-i18n-key="eventos.personas.50">Más de 50</span></label>
          </div>
        </div>

        <div class="campo">
          <label for="tipo_evento" data-i18n-key="eventos.tipo">Tipo de evento</label>
          <select aria-label="Tipo de evento" id="tipo_evento" name="tipo_evento" data-i18n-aria="eventos.tipo" data-i18n-announce="eventos.tipo">
            <option value="" data-i18n-key="eventos.sel">Seleccionar</option>
            <option data-i18n-key="eventos.tipo.empresa">Evento o comida de empresa</option>
            <option data-i18n-key="eventos.tipo.boda">Boda</option>
            <option data-i18n-key="eventos.tipo.comunion">Comunión</option>
            <option data-i18n-key="eventos.tipo.cumple">Cumpleaños</option>
            <option data-i18n-key="eventos.tipo.graduacion">Graduación</option>
            <option data-i18n-key="eventos.tipo.baby">Baby shower</option>
            <option data-i18n-key="eventos.tipo.bautizo">Bautizo</option>

          </select>
        </div>

        <div class="campo">
          <label data-i18n-key="eventos.exclusivo">¿Quieres un espacio exclusivo?</label>
          <label class="check">
            <input aria-label="Espacio exclusivo" data-i18n-aria="eventos.exclusivo" data-i18n-announce="eventos.exclusivo" type="checkbox" name="exclusivo">
            <span data-i18n-key="eventos.exclusivo.op">Espacio exclusivo / Zona reservada</span>
          </label>
        </div>

        <div class="campo full">
          <label for="mensaje" data-i18n-key="eventos.mensaje">Escríbenos tu idea</label>
          <textarea aria-label="Mensaje" id="mensaje" name="mensaje" data-i18n-placeholder="eventos.mensaje" data-i18n-aria="eventos.mensaje" data-i18n-announce="eventos.mensaje" placeholder="Escríbenos tu idea"></textarea>
        </div>
        <button type="submit" class="btn-enviar" data-i18n-key="eventos.enviar">Enviar</button>

      </form>

    </div>

  </section>

  <!-- ================= Eventos ================= -->
  <section id="plato-autor" class="content-section">

    <div class="moving-wrapper">

      <!-- BLOQUE 1 -->
      <div class="moving-grid">

        <div class="plato">
          <img src="../../public/assets/image/Eventos/Even1.jpg" alt="">
        </div>

        <div class="plato">
          <img src="../../public/assets/image/Eventos/Even2.jpg" alt="">
        </div>

        <div class="plato">
          <img src="../../public/assets/image/Eventos/Even3.jpg" alt="">
        </div>

        <div class="plato">
          <video autoplay muted loop playsinline>
            <source src="../../public/assets/videos/Eventos/Evento.mp4" type="video/mp4">
          </video>
        </div>

      </div>

    </div>

  </section>
  <!-- FOOTER -->
  <?php include __DIR__ . '/../include/footer.php'; ?>


  <script>
    const noti = document.getElementById("notificacion");
    if (noti) {
      setTimeout(() => {
        noti.style.opacity = "0";
        noti.style.transition = "opacity 0.5s ease";
        setTimeout(() => noti.remove(), 500);
      }, 4000);
    }
  </script>
  <!-- ADAPTACION: idiomas + audio en foco + carrusel -->
  <script src="../../public/js/idiomas.js"></script>
  <script src="../../public/js/accesibilidad.js"></script>
  <script src="../../public/js/carrusel.js"></script>

</body>

</html>
