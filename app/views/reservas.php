<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title> RESERVAS | NEUX</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../public/assets/css/estilo.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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
    <div class="notificacion-exito" id="notificacion" data-i18n-key="reservas.ok">
      Tu reserva ha sido realizada con éxito. Revisa tu correo electrónico.
    </div>
  <?php endif; ?>


  <section id="contenido" class="reservas-section">

    <h1 data-i18n-key="reservas.title">Reservas</h1>
    <p class="reservas-sub" data-i18n-key="reservas.sub">Dinos cuándo quieres que comience la magia</p>

    <form class="form-reserva" method="POST" action="../php/procesar_reserva.php">
      <input type="hidden" name="lang" value="es">

      <label for="nombre" data-i18n-key="reservas.nombre">Nombre completo</label>
      <input aria-label="Nombre completo" id="nombre" type="text" name="nombre" data-i18n-placeholder="reservas.nombre" data-i18n-aria="reservas.nombre" data-i18n-announce="reservas.nombre" placeholder="Nombre completo" required>
      <label for="telefono" data-i18n-key="reservas.tel">Teléfono</label>
      <input aria-label="Teléfono" id="telefono" type="tel" name="telefono" data-i18n-placeholder="reservas.tel" data-i18n-aria="reservas.tel" data-i18n-announce="reservas.tel" placeholder="Teléfono" required>
      <label for="email" data-i18n-key="reservas.email">Correo electrónico</label>
      <input aria-label="Correo electrónico" id="email" type="email" name="email" data-i18n-placeholder="reservas.email" data-i18n-aria="reservas.email" data-i18n-announce="reservas.email" placeholder="Correo electrónico" required>

      <div class="reserva-row">
        <label class="sr-only" for="personas" data-i18n-key="reservas.personas">Personas</label>
        <input aria-label="Personas" id="personas" type="number" name="personas" min="1" max="10" data-i18n-placeholder="reservas.personas" data-i18n-aria="reservas.personas" data-i18n-announce="reservas.personas" placeholder="Personas" required>

        <?php $year = date("Y"); ?>
        <label class="sr-only" for="fecha" data-i18n-key="reservas.fecha">Fecha</label>
        <input aria-label="Fecha" type="date" name="fecha" id="fecha"
          data-i18n-aria="reservas.fecha" data-i18n-announce="reservas.fecha"
          min="<?= $year ?>-01-01"
          max="<?= $year ?>-12-31"
          required>

        <label class="sr-only" for="hora" data-i18n-key="reservas.hora">Hora</label>
        <select aria-label="Hora" name="hora" id="hora" data-i18n-aria="reservas.hora" data-i18n-announce="reservas.hora" required>
          <option data-i18n-key="reservas.hora" value="">Hora</option>
        </select>
      </div>

      <label for="zona" data-i18n-key="reservas.zona">Zona</label>
      <select aria-label="Zona" id="zona" name="zona" data-i18n-aria="reservas.zona" data-i18n-announce="reservas.zona" required>
        <option data-i18n-key="reservas.zona" value="" disabled selected hidden>Zona</option>
        <option data-i18n-key="reservas.zona1">El Origen - Salón del Árbol</option>
        <option data-i18n-key="reservas.zona2">The Lab - Zona de Barra y Atrio</option>
        <option data-i18n-key="reservas.zona3">Horizonte NEUX - Terraza Acristalada</option>
        <option data-i18n-key="reservas.zona4">Nébula - Salón Íntimo</option>
      </select>

      <button class="btn" data-i18n-key="reservas.btn" data-i18n-announce="reservas.btn">Confirmar reserva</button>
    </form>

  </section>

  <script>
    const horas = ["13:00", "13:30", "14:00", "14:30", "15:00", "15:30", "16:00", "16:30", "17:00", "17:30",
      "18:00", "18:30", "19:00", "19:30", "20:00", "20:30", "21:00", "21:30", "22:00", "22:30",
      "23:00", "23:30", "00:00", "00:30"
    ];

    const selectHora = document.getElementById("hora");
    horas.forEach(h => {
      const o = document.createElement("option");
      o.value = h;
      o.textContent = h;
      selectHora.appendChild(o);
    });

    /* --- Bloqueo de días completos ------*/
    fetch("../php/fechas-bloqueadas.php")
      .then(r => r.json())
      .then(fechas => {
        document.getElementById("fecha").addEventListener("change", e => {
          if (fechas.includes(e.target.value)) {
            alert("Este día está completo");
            e.target.value = "";
          }
        });
      });
  </script>



  <?php include __DIR__ . '/../include/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script>
    flatpickr("input[name='fecha_evento']", {
      dateFormat: "Y-m-d",
      minDate: "today"
    });
  </script>

  <!-- ADAPTACION: idiomas + audio en foco -->
  <script src="../../public/js/idiomas.js"></script>
  <script src="../../public/js/accesibilidad.js"></script>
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


</body>

</html>
