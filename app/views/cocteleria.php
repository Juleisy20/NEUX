<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>COCTELERÍA | NEUX</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../public/assets/css/estilo.css">
</head>

<body>
  <a class="skip-link" href="#contenido">Saltar al contenido principal</a> <!-- ADAPTACION -->

  <!-- ================= NAVBAR ================= -->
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
  </header>

  <main id="contenido" class="page">

    <div class="menu-selector" role="navigation" aria-label="Secciones de coctelería"> <!-- ADAPTACION -->
      <a data-i18n-key="cocteles.title" href="#cocteles">NUESTROS CÓCTELES</a>
      <a data-i18n-key="cocteles.novedades" href="#novedades">NOVEDADES SEMANALES</a>
    </div>

    <!-- ================= COCTELERÍA ================= -->
    <section id="cocteles" class="content-section">
      <h2 data-i18n-key="cocteles.title">Nuestros Cócteles</h2>

      <div class="moving-wrapper">

        <!-- ===== BLOQUE 1 ===== -->
        <div class="moving-grid">

          <!-- COCTEL -->
          <div class="plato coctel">
            <div class="plato-img">
              <img src="../../public/assets/image/Cocteleria/Carta/Coctel1.jpg" alt="Sweet Heart Fizz">
              <div class="alergenos-tooltip">
                <strong>Alérgenos:</strong> Alcohol<br>
                <strong>Trazas:</strong> Frutos de cáscara
              </div>
            </div>
            <div class="plato-info">
              <h3>Sweet Heart Fizz</h3>
              <span>12,00€</span>
              <p>Cóctel vibrante y elegante de color rojo intenso.</p>
            </div>
          </div>

          <div class="plato coctel">
            <div class="plato-img">
              <img src="../../public/assets/image/Cocteleria/Carta/Coctel2.jpg" alt="Bramble del Bosque">
              <div class="alergenos-tooltip">
                <strong>Alérgenos:</strong> Alcohol<br>
                <strong>Trazas:</strong> Frutos de cáscara, altramuces
              </div>
            </div>
            <div class="plato-info">
              <h3>Bramble del Bosque</h3>
              <span>10,00€</span>
              <p>Refrescante, servido sobre hielo picado.</p>
            </div>
          </div>

          <div class="plato coctel">
            <div class="plato-img">
              <img src="../../public/assets/image/Cocteleria/Carta/Coctel3.jpg" alt="Exotic Twist">
              <div class="alergenos-tooltip">
                <strong>Alérgenos:</strong> Alcohol, Sésamo, Sulfitos<br>
                <strong>Trazas:</strong> Gluten
              </div>
            </div>
            <div class="plato-info">
              <h3>Exotic Twist</h3>
              <span>17,00€</span>
              <p>Variante exótica con fruta de la pasión.</p>
            </div>
          </div>

          <div class="plato coctel">
            <div class="plato-img">
              <img src="../../public/assets/image/Cocteleria/Carta/Coctel4.jpg" alt="Piña Colada Premium">
              <div class="alergenos-tooltip">
                <strong>Alérgenos:</strong> Alcohol y Lácteos<br>
                <strong>Trazas:</strong> Sulfitos
              </div>
            </div>
            <div class="plato-info">
              <h3>Piña Colada Premium</h3>
              <span>10,00€</span>
              <p>Clásico tropical de textura cremosa.</p>
            </div>
          </div>

          <div class="plato coctel">
            <div class="plato-img">
              <img src="../../public/assets/image/Cocteleria/Carta/Coctel5.jpg" alt="Whiskey Smash">
              <div class="alergenos-tooltip">
                <strong>Alérgenos:</strong> Alcohol<br>
                <strong>Trazas:</strong> Ninguna
              </div>
            </div>
            <div class="plato-info">
              <h3>Whiskey Smash</h3>
              <span>12,50€</span>
              <p>Robusto y refrescante con hielo crushed.</p>
            </div>
          </div>

          <div class="plato coctel">
            <div class="plato-img">
              <img src="../../public/assets/image/Cocteleria/Carta/Coctel6.jpg" alt="Tropical Electric">
              <div class="alergenos-tooltip">
                <strong>Alérgenos:</strong> Alcohol<br>
                <strong>Trazas:</strong> Colorantes (E-133)
              </div>
            </div>
            <div class="plato-info">
              <h3>Tropical Electric</h3>
              <span>10,50€</span>
              <p>Azul turquesa servido en vaso highball.</p>
            </div>
          </div>

        </div>
      </div>







      <!-- ================= SIN ALCOHOL ================= -->
      <section id="cocteleria-sin" class="content-section">

        <h3 class="subtitulo" data-i18n-key="cocteles.sin">Sin Alcohol</h3>

        <div class="moving-wrapper">
          <div class="moving-grid">
            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Carta/Sin2.jpg" alt="Gema Violeta">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Ninguno.<br>
                  <strong>Trazas:</strong> Frutos de cáscara.
                </div>
              </div>
              <div class="plato-info">
                <h3>Gema Violeta</h3>
                <span>9,00€</span>
                <p>Infusión fría de frutos del bosque y flor de guisante mariposa.</p>
              </div>
            </div>

            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Carta/Sin3.jpg" alt="Hibisco & Coco">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Ninguno.<br>
                  <strong>Trazas:</strong> Frutos de cáscara (coco).
                </div>
              </div>
              <div class="plato-info">
                <h3>Hibisco & Coco</h3>
                <span>8,50€</span>
                <p>Agua de coco, sirope de hibisco y pétalos florales.</p>
              </div>
            </div>

            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Carta/Sin4.jpg" alt="Terciopelo Carmesí">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Ninguno.<br>
                  <strong>Trazas:</strong> Sulfitos.
                </div>
              </div>
              <div class="plato-info">
                <h3>Terciopelo Carmesí</h3>
                <span>10,00€</span>
                <p>Zumo de arándanos y frambuesa con esencia botánica.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="menu-lista">
          <h4 class="coctel-sin">Más Creaciones Mocktail</h4>

          <div class="menu-item-linea">
            <div class="menu-texto">
              <h3>Brisa de Lima y Coral - Refrescante - </h3>
              <p>Base de sirope artesano de frutos rojos, tónica premium y aire cítrico de lima y jengibre.</p>
              <div class="alergenos-plato">
                <span class="alergenos-link">Alérgenos y trazas</span>
                <div class="alergenos-tooltip">
                  Alérgenos: <div>Ninguno.</div><br>
                  Trazas: <div>Frutos de cáscara.</div>
                </div>
              </div>
            </div>
            <span class="menu-precio">9,50€</span>
          </div>

          <div class="menu-item-linea">
            <div class="menu-texto">
              <h3>Bosque de Trufa y Pimienta - Intenso - </h3>
              <p>Zumo de uva tinta infusionado con bayas de enebro, esencia de trufa negra y perlas de AOVE.</p>
              <div class="alergenos-plato">
                <span class="alergenos-link">Alérgenos y trazas</span>
                <div class="alergenos-tooltip">
                  Alérgenos: <div>Ninguno.</div><br>
                  Trazas: <div>Ninguna.</div>
                </div>
              </div>
            </div>
            <span class="menu-precio">10,50€</span>
          </div>

          <div class="menu-item-linea">
            <div class="menu-texto">
              <h3>Pistacho Dream & Cream - Cremoso - </h3>
              <p>Crema de pistacho siciliano, leche de coco ahumada y ralladura de parmesano dulce.</p>
              <div class="alergenos-plato">
                <span class="alergenos-link">Alérgenos y trazas</span>
                <div class="alergenos-tooltip">
                  Alérgenos: <div>Lácteos y Frutos de cáscara.</div><br>
                  Trazas: <div>Gluten.</div>
                </div>
              </div>
            </div>
            <span class="menu-precio">11,00€</span>
          </div>

          <div class="menu-item-linea">
            <div class="menu-texto">
              <h3>Alcachofa Sour & Trufa - Digestivo - </h3>
              <p>Extracto de alcachofa natural, miel de agave, limón sutil y escamas de sal Maldon.</p>
              <div class="alergenos-plato">
                <span class="alergenos-link">Alérgenos y trazas</span>
                <div class="alergenos-tooltip">
                  Alérgenos: <div>Ninguno.</div><br>
                  Trazas: <div>Sésamo y mostaza.</div>
                </div>
              </div>
            </div>
            <span class="menu-precio">8,50€</span>
          </div>

          <div class="menu-item-linea">
            <div class="menu-texto">
              <h3>Exótico Maracuyá & Coco - Tropical - </h3>
              <p>Mousse líquida de fruta de la pasión, leche de coco tostada y perlas de mango cítrico.</p>
              <div class="alergenos-plato">
                <span class="alergenos-link">Alérgenos y trazas</span>
                <div class="alergenos-tooltip">
                  Alérgenos: <div>Lácteos y Soja.</div><br>
                  Trazas: <div>Frutos de cáscara.</div>
                </div>
              </div>
            </div>
            <span class="menu-precio">10,00€</span>
          </div>
        </div>

      </section>





      <!-- ================= NOVEDADES ================= -->
      <section id="novedades" class="content-section">
        <h2 data-i18n-key="cocteles.novedades">Novedades Semanales</h2>

        <div class="moving-wrapper">

          <!-- ===== BLOQUE 1 ===== -->
          <div class="moving-grid">


            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Novedades/Coctel1.jpg" alt="Sweet Heart Fizz">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Alcohol<br>
                  <strong>Trazas:</strong> Frutos de cáscara.
                </div>
              </div>
              <div class="plato-info">
                <h3>Spicy Mango Ritual</h3>
                <span>12,00€</span>
                <p>Una base tropical de mango y cítricos con un borde de tajín.</p>
              </div>
            </div>

            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Novedades/Coctel2.jpg" alt="Cinnamon Ember">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Alcohol y Huevo<br>
                  <strong>Trazas:</strong> Sulfitos.
                </div>
              </div>
              <div class="plato-info">
                <h3>Cinnamon Ember</h3>
                <span>14,50€</span>
                <p>Cóctel ahumado con notas de naranja y anís.</p>
              </div>
            </div>

            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Novedades/Coctel3.jpg" alt="Piña Colada Cloud">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Alcohol y Lácteos.<br>
                  <strong>Trazas:</strong>Frutos de cáscara.
                </div>
              </div>
              <div class="plato-info">
                <h3>Piña Colada Cloud</h3>
                <span>11,00€</span>
                <p>VEl clásico renovado.</p>
              </div>
            </div>

            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Novedades/Coctel4.jpg" alt="Matcha Zen Garden">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Alcohol y Huevo<br>
                  <strong>Trazas:</strong> Sésamo.
                </div>
              </div>
              <div class="plato-info">
                <h3>Matcha Zen Garden </h3>
                <span>13,00€</span>
                <p>Elegante combinación de té matcha.</p>
              </div>
            </div>

            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Novedades/Coctel5.jpg" alt="Crimson Rose">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Alcohol y Huevo<br>
                  <strong>Trazas:</strong> Frutos de cáscara.
                </div>
              </div>
              <div class="plato-info">
                <h3>Crimson Rose</h3>
                <span>13,50€</span>
                <p>Elixir de granada y frutos rojos con aroma de rosas.</p>
              </div>
            </div>

            <div class="plato coctel">
              <div class="plato-img">
                <img src="../../public/assets/image/Cocteleria/Novedades/Coctel6.jpg" alt="Passion Sunset">
                <div class="alergenos-tooltip">
                  <strong>Alérgenos:</strong> Alcohol<br>
                  <strong>Trazas:</strong> Sulfitos
                </div>
              </div>
              <div class="plato-info">
                <h3>Passion Sunset</h3>
                <span>12,50€</span>
                <p>Mezcla vibrante de maracuyá y frambuesas.</p>
              </div>
            </div>

          </div>
        </div>

      </section>
  </main>

      <!-- FOOTER -->
      <?php include __DIR__ . '/../include/footer.php'; ?>

      <!-- ADAPTACION: idiomas + audio en foco + carrusel -->
      <script src="../../public/js/idiomas.js"></script>
      <script src="../../public/js/accesibilidad.js"></script>
      <script src="../../public/js/carrusel.js"></script>

</body>

</html>
