<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title> GASTRONOMÍA | NEUX</title>
  <link rel="stylesheet" href="../../public/assets/css/estilo.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>
  <a class="skip-link" href="#contenido">Saltar al contenido principal</a> <!-- ADAPTACION -->

  <header class="navbar">
    <img src="../../public/assets/image/Nombre.png" class="logo" alt="NEUX">
    <nav>
      <a data-i18n-key="nav.home" href="../../public/index.php">INICIO</a>
      <a data-i18n-key="nav.gastro" href="gastronomia.php">GASTRONOMÍA</a>
      <a data-i18n-key="nav.cocktail" href="cocteleria.php">COCTELERÍA</a>
      <a data-i18n-key="nav.reservas" href="reservas.php">RESERVAS</a>
      <a data-i18n-key="nav.eventos" href="eventos.php">EVENTOS</a>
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

    <div class="lang-switch">
      <button class="lang-button" aria-haspopup="true" aria-expanded="false">
      </button>
      <div class="lang-menu" role="menu">
        <label class="lang-option" role="menuitem">
          <input type="radio" name="lang" value="es" checked>
          <span>🇪🇸 Español</span>
        </label>
        <label class="lang-option" role="menuitem">
          <input type="radio" name="lang" value="en">
          <span>🇬🇧 English</span>
        </label>
        <label class="lang-option" role="menuitem">
          <input type="radio" name="lang" value="pt">
          <span>🇵🇹 Português</span>
        </label>
      </div>
    </div>
  </header>

  <main id="contenido" class="page">



    <!-- SELECTOR -->
    <div class="menu-selector" role="navigation" aria-label="Secciones de gastronomía"> <!-- ADAPTACION -->
      <a data-i18n-key="selector.autor" href="#plato-autor">PLATOS DE AUTOR</a>
      <a data-i18n-key="selector.carta" href="#carta">CARTA</a>
      <a data-i18n-key="selector.menu" href="#menu">MENÚ</a>
      <a data-i18n-key="selector.novedades" href="#novedades">NOVEDADES</a>
    </div>


    <!-- ================= PLATOS DE AUTOR ================= -->
    <section id="plato-autor" class="content-section">

      <h2>Platos de autor</h2>

      <div class="moving-wrapper">

        <!-- BLOQUE 1 -->
        <div class="moving-grid">

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/De autor/Plato1.jpg" alt="">
            <div class="plato-info">
              <h3>Solomillo “Ocaso del Bosque”</h3>
              <span>24€</span>
              <p>Salsa aterciopelada de frutos rojos</p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/De autor/Plato2.jpg" alt="Eterna Primavera">
            <div class="plato-info">
              <h3>Eterna Primavera</h3>
              <span>10€</span>
              <p>Postre en forma de manzana </p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/De autor/Plato3.jpg" alt="">
            <div class="plato-info">
              <h3>Merluza “Jardín de Ocaso”</h3>
              <span>18€</span>
              <p>Velouté de zanahoria</p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/De autor/Plato4.jpg" alt="">
            <div class="plato-info">
              <h3>Pera dorada de temporada</h3>
              <span>15€</span>
              <p>Texturas dulces con pan de oro</p>
            </div>
          </div>

        </div>

      </div>
    </section>



    <!-- ================= CARTA ================= -->
    <section id="carta" class="content-section">

      <h2>Carta</h2>

      <!-- ENTRANTES -->
      <h3 class="subtitulo">Entrantes</h3>

      <div class="moving-wrapper">

        <!-- BLOQUE 1 -->
        <div class="moving-grid">

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato1.jpg" alt="Tacos de Atún Rojo y Mango">
            <div class="plato-info">
              <h3>Tacos de Atún Rojo y Mango</h3>
              <span>18,00€</span>
              <p>Wantán crujiente y aliño cítrico</p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato2.jpg" alt="Esencia de Tomate de Huerto">
            <div class="plato-info">
              <h3>Esencia de Tomate de Huerto</h3>
              <span>12,50€</span>
              <p>Nieve de mozzarella · Vegetariano</p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato3.jpg" alt="Croquetas de Tradición">
            <div class="plato-info">
              <h3>Croquetas de Tradición</h3>
              <span>12,00€</span>
              <p>Velo ibérico y cremosidad interior</p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato4.jpg" alt="Tartaletas de Gruyère y Setas">
            <div class="plato-info">
              <h3>Tartaletas de Gruyère y Setas</h3>
              <span>10,00€</span>
              <p>Hojaldre fino · Vegetariano</p>
            </div>
          </div>

        </div>

      </div>








      <!-- PRINCIPALES -->
      <h3 class="subtitulo">Principales</h3>

      <div class="moving-wrapper">

        <!-- BLOQUE 1 -->
        <div class="moving-grid">

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato5.jpg" alt="Filete Mignon en Corona de Langostinos">
            <div class="plato-info">
              <h3>Filete Mignon en Corona de Langostinos</h3>
              <span>28,00 €</span>
              <p>Solomillo de res, langostinos al grill y emulsión de eneldo.</p>
            </div>
          </div>
          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato6.jpg" alt="Cordon Bleu de Ave en Costra Dorada">
            <div class="plato-info">
              <h3>Cordon Bleu de Ave en Costra Dorada</h3>
              <span>16,50 €</span>
              <p>Suprema de ave, jamón serrano, puré de seda y velouté de mostaza.</p>
              </small>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato7.jpg" alt="Bogavante sobre Risotto de Cítricos ">
            <div class="plato-info">
              <h3>Bogavante sobre Risotto de Cítricos </h3>
              <span>34,00€</span>
              <p>Cola de bogavante braseada, risotto cremoso al limón y flores orgánicas. </p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Plato8.jpg" alt="Risotto de Gamba y Teja de Parmesano">
            <div class="plato-info">
              <h3>Risotto de Gamba y Teja de Parmesano</h3>
              <span>24,50€</span>
              <p>Arroz meloso de marisco, gamba roja al punto y crujiente de queso parmesano. </p>
            </div>
          </div>

        </div>

      </div>

      <!--  POSTRES  -->
      <h3 class="subtitulo">Postres</h3>


      <div class="moving-wrapper">

        <!-- BLOQUE 1 -->
        <div class="moving-grid">

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Postre1.jpg" alt="Panna Cotta de Arándanos y Terciopelo Blanco">
            <div class="plato-info">
              <h3>Panna Cotta de Arándanos y Terciopelo Blanco</h3>
              <span>10,50 €</span>
              <p>Base cremosa de vainilla de Papantla, coulis de frutos del bosque y encaje de azúcar.</p>
            </div>
          </div>
          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Postre2.jpg" alt="Domo de Mango y Crumble de Mantequilla ">
            <div class="plato-info">
              <h3>Domo de Mango y Crumble de Mantequilla </h3>
              <span>9,50€</span>
              <p>Mousse de mango premium sobre tierra de galleta artesanal y flores orgánicas.</p>
              </small>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Postre3.jpg" alt="Trifásico de Mascarpone y Cerezas Bruna">

            <div class="plato-info">
              <h3>Trifásico de Mascarpone y Cerezas Bruna</h3>
              <span>10,00€</span>
              <p> Capas de mousse de mascarpone, confitura de cereza negra y tierra de galleta artesanal. </p>
            </div>
          </div>

          <div class="plato">
            <img src="../../public/assets/image/Gastronomia/Carta/Postre4.jpg" alt="Red Velvet Imperial con Fresas del Huerto">
            <div class="plato-info">
              <h3>Red Velvet Imperial con Fresas del Huerto</h3>
              <span>9,00 €</span>
              <p>Bizcocho aterciopelado de cacao, crema ligera de queso y fresas naturales. </p>
            </div>
          </div>

        </div>


    </section>



    <!-- ================= MENU DEGUSTACIÓN ================= -->


    <section id="menu" class="content-section menu-lista">
      <h2>Menú Degustación</h2>


      <div class="menu-item-linea">
        <div class="menu-texto">
          <h3>Vieiras Selladas al Cora - Entrante - </h3>
          <p>Vieiras a la plancha, emulsión de sus corales y aire de lima</p>

          <div class="alergenos-plato">
            <span class="alergenos-link">Alérgenos y trazas</span>
            <div class="alergenos-tooltip">
              Alérgenos:
              <div>Moluscos.</div>
              <br>
              Tranzas:
              <div>Pescado y crustáceos.</div>

            </div>
          </div>
        </div>

        <span class="menu-precio">22,00€</span>
      </div>

      <div class="menu-item-linea">
        <div class="menu-texto">
          <h3>Carpaccio de Presa y Trufa - Primer plato - </h3>
          <p>Finas láminas de ibérico, lascas de trufa negra y perlas de AOVE. </p>

          <div class="alergenos-plato">
            <span class="alergenos-link">Alérgenos y trazas</span>
            <div class="alergenos-tooltip">
              Alérgenos:
              <div>Ninguno.</div>
              <br>
              Tranzas:
              <div>Frutos de cáscara y lácteos.</div>

            </div>
          </div>
        </div>

        <span class="menu-precio">18,50€</span>
      </div>


      <div class="menu-item-linea">
        <div class="menu-texto">
          <h3>Burrata Ahumada y Pistacho - Segundo plato - </h3>
          <p>Queso burrata al humo de encina, pesto de pistacho y crujiente de parmesano. </p>

          <div class="alergenos-plato">
            <span class="alergenos-link">Alérgenos y trazas</span>
            <div class="alergenos-tooltip">
              Alérgenos:
              <div>Lácteos y Frutos de cáscara.</div>
              <br>
              Tranzas:
              <div>Gluten.</div>

            </div>
          </div>
        </div>

        <span class="menu-precio">15,50€</span>
      </div>

      <div class="menu-item-linea">
        <div class="menu-texto">
          <h3>Alcachofas Confitadas a la Brasa - Tercer plato - </h3>
          <p>Flores de alcachofa, escamas de sal Maldon y aceite de trufa blanca. </p>

          <div class="alergenos-plato">
            <span class="alergenos-link">Alérgenos y trazas</span>
            <div class="alergenos-tooltip">
              Alérgenos:
              <div>Ninguno.</div>
              <br>
              Tranzas:
              <div>Sésamo y mostaza</div>

            </div>
          </div>
        </div>

        <span class="menu-precio">14,00€</span>
      </div>



      <div class="menu-item-linea">
        <div class="menu-texto">
          <h3>Esfera de Maracuyá y Nieve de Coco - Postre - </h3>
          <p>Domo de chocolate blanco relleno de mousse de fruta de la pasión, sobre tierra de coco tostado y perlas de mango cítrico. </p>

          <div class="alergenos-plato">
            <span class="alergenos-link">Alérgenos y trazas</span>
            <div class="alergenos-tooltip">
              Alérgenos:
              <div> Lácteos, Huevos, Soja.</div>
              <br>
              Tranzas:
              <div>Frutos de cáscara y Gluten.</div>

            </div>
          </div>
        </div>

        <span class="menu-precio">11,50 €</span>
      </div>


    </section>




    <!-- ================= NOVEDADES ================= -->
    <section id="novedades" class="content-section novedades">
      <h2>Nuestras Novedades</h2>

      <div class="novedades-grid">

        <div class="novedad">
          <div class="novedad-img">
            <img src="../../public/assets/image/Gastronomia/Novedades/Novedad1.jpg" alt="Bosque de Chocolate y Cereza">
          </div>

          <div class="plato-info">
            <h3>Bosque de Chocolate y Cereza</h3>
            <span>12,50€</span>
            <p>Árbol de chocolate amargo, cereza glaseada en espejo y tierra de cacao.</p>
          </div>
        </div>

        <div class="novedad">
          <div class="novedad-img">
            <img src="../../public/assets/image/Gastronomia/Novedades/Novedad2.jpg" alt="Langostinos al Grill y Rosa de Huerto">
          </div>

          <div class="plato-info">
            <h3>Langostinos al Grill y Rosa de Huerto</h3>
            <span>26,00€</span>
            <p>Colas de langostino braseadas, espiral de vegetales tiernos y emulsión de pimiento.</p>
          </div>
        </div>

      </div>
    </section>

    <!-- FOOTER -->
    <?php include __DIR__ . '/../include/footer.php'; ?>



  <!-- ADAPTACION: idiomas + audio en foco + carrusel -->
  <script src="../../public/js/idiomas.js"></script>
  <script src="../../public/js/accesibilidad.js"></script>
  <script src="../../public/js/carrusel.js"></script>

</body>

</html>
