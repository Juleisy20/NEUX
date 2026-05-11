<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>NEUX</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/estilo.css">
</head>

<body>
  <a class="skip-link" href="#contenido">Saltar al contenido principal</a> <!-- ADAPTACION: acceso rápido -->

  <!-- NAVBAR -->
  <header class="navbar">
    <img src="./assets/image/Nombre.png" class="logo" alt="NEUX">

    <nav>
      <a data-i18n-key="nav.home" href="index.php">INICIO</a>
      <a data-i18n-key="nav.gastro" href="../app/views/gastronomia.php">GASTRONOMÍA</a>
      <a data-i18n-key="nav.cocktail" href="../app/views/cocteleria.php">COCTELERÍA</a>
      <a data-i18n-key="nav.reservas" href="../app/views/reservas.php">RESERVAS</a>
      <a data-i18n-key="nav.eventos" href="../app/views/eventos.php">EVENTOS</a>
      <a data-i18n-key="nav.trabaja" href="../app/php/trabaja.php">TRABAJA CON NOSOTROS</a>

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

  <main id="contenido">
  <!-- HERO -->
  <section class="hero">
    <div class="hero-portada">
      <img src="./assets/image/Logo.png" alt="Portada NEUX">
    </div>

    <div class="hero-text">
      <h1 data-i18n-key="home.hero.title">BIENVENIDOS<br> A NEUX</h1>
      <a href="../app/views/reservas.php" class="btn" data-i18n-key="home.hero.cta">RESERVA AHORA</a>
    </div>
  </section>

  <!-- ================= PRESENTACIÓN DEL LOCAL ================= -->
  <section id="plato-autor" class="content-section">
    

    <div class="moving-wrapper">

      <!-- BLOQUE 1 -->
      <div class="moving-grid">

        <div class="plato">
          <img src="./assets/image/Local/Parte1.jpg" alt="">
          <div class="plato-info">
            <h3 data-i18n-key="home.local.origen.t">El Origen</h3>
            <span data-i18n-key="home.local.origen.d">El Salón del Árbol</span>
          </div>
        </div>

        <div class="plato">
          <img src="./assets/image/Local/Parte2.jpg" alt="">
          <div class="plato-info">
            <h3 data-i18n-key="home.local.lab.t">“The Lab”</h3>
            <span data-i18n-key="home.local.lab.d">La Zona de Barra y Atrio</span>

          </div>
        </div>

        <div class="plato">
          <img src="./assets/image/Local/Parte3.jpg" alt="">
          <div class="plato-info">
            <h3 data-i18n-key="home.local.nebula.t"> “Nébula”</h3>
            <span data-i18n-key="home.local.nebula.d">El Salón Íntimo</span>
          </div>
        </div>

        <div class="plato">
          <img src="./assets/image/Local/Parte4.jpg" alt="">
          <div class="plato-info">
            <h3 data-i18n-key="home.local.horizonte.t">Horizonte NEUX</h3>
            <span data-i18n-key="home.local.horizonte.d">La Terraza Acristalada</span>
          </div>
        </div>

      </div>

    </div>
  </section>






  <!-- NUESTRA HISTORIA -->
  <section class="historia">
    <div class="historia-container">

      <div class="historia-img">
        <img src="./assets/image/Historia.jpeg" alt="Nuestra historia">
      </div>

      <div class="historia-texto">
        <h2 data-i18n-key="home.story.title">Nuestra Historia</h2>
        <p class="historia-subtitulo">Del Aula a la Mesa</p>
        
        <p data-i18n-key="home.story.p1">
          <b>NEUX </b> no nació en una oficina, ni fue el resultado de un estudio de mercado convencional. 
          Nació entre líneas de código, café frío y una visión clara: la tecnología y la gastronomía debían encontrarse en un mismo lugar.
        </p>

        <p data-i18n-key="home.story.p2">
          Lo que comenzó como el proyecto final para una asignatura - el reto técnico de digitalizar la experiencia culinaria— pronto cobró una dimensión distinta. Lo que empezó frente a una pantalla buscando la interfaz perfecta, se transformó en una obsesión por fusionar la precisión del desarrollo de software con la calidez de la cocina de vanguardia.
        </p>

        <p data-i18n-key="home.story.p3">
          Ese <b> "proyecto de clase"</b> se convirtió en el motor de noches sin descanso, donde la lógica de la programación se mezcló con la creatividad de la coctelería de autor. Decidimos que NEUX no sería solo una plataforma o un concepto teórico, sino un espacio físico donde la innovación tecnológica sirve para que el producto y el sabor sean los verdaderos protagonistas.
        </p>

        <p data-i18n-key="home.story.p3">
        Hoy, <b>NEUX </b> es la materialización de ese código fuente. Es el lugar donde la frescura de una idea nacida en las aulas de desarrollo se encuentra con la excelencia gastronómica, demostrando que cuando la pasión por crear algo nuevo guía el camino, los proyectos académicos se convierten en experiencias que se pueden saborear.
      </div>

    </div>
  </section>

  <!-- TRABAJA CON NOSOTROS -->
  <section class="trabaja">
    <div class="trabaja-container">

      <!-- TEXTO -->
      <div class="trabaja-texto">
        <h2 data-i18n-key="home.work.title">Trabaja con Nosotros</h2>

        <strong data-i18n-key="home.work.lead">Tu talento es el ingrediente que nos falta.</strong>

        <p data-i18n-key="home.work.p">
          Buscamos personas que no se conforman, que aman la técnica y disfrutan
          sorprendiendo a los demás. Ofrecemos un espacio donde tu pasión por la
          gastronomía puede brillar y evolucionar.
          <br><br>
          ¿Te sumas al reto?
        </p>

        <a href="../app/php/trabaja.php" class="btn" data-i18n-key="home.work.cta">Enviar Curriculum</a>
      </div>


      <div class="trabaja-video">
        <video autoplay muted loop playsinline aria-label="Video de ambiente del trabajo en NEUX; sin audio esencial">
          <source src="./assets/videos/TrabajoNeux.mp4" type="video/mp4">
        </video>
      </div>

    </div>
  </section>
  </main>


  <!-- FOOTER -->
  <?php include __DIR__ . '/../app/include/footer.php'; ?>

  <!-- ADAPTACION: audio en foco y carrusel -->
  <script src="./js/idiomas.js"></script>
  <script src="./js/accesibilidad.js"></script>
  <script src="./js/carrusel.js"></script>

</body>

</html>
