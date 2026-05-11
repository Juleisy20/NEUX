/*------------ ADAPTACION: selector de idioma con banderas y textos básicos --------------*/
(function () {
  const LANG_KEY = 'neux_lang';
  const defaultLang = 'es';
  const dict = {
    es: {
      'nav.home': 'INICIO',
      'nav.gastro': 'GASTRONOMÍA',
      'nav.cocktail': 'COCTELERÍA',
      'nav.reservas': 'RESERVAS',
      'nav.eventos': 'EVENTOS',
      'nav.trabaja': 'TRABAJA CON NOSOTROS',
      'selector.autor': 'PLATOS DE AUTOR',
      'selector.carta': 'CARTA',
      'selector.menu': 'MENÚ',
      'selector.novedades': 'NOVEDADES',
      'cocteles.title': 'Nuestros Cócteles',
      'cocteles.sin': 'Sin Alcohol',
      'cocteles.novedades': 'Novedades Semanales',
      'cocteles.form.title': 'Celebra tu evento en NEUX',
      'cocteles.form.sub': 'Elegancia, exclusividad y experiencia gastronómica premium.',
      'cocteles.form.heading': 'Solicitud de evento con carta de cócteles',
      'cocteles.form.note': 'Para grupos menores de 20 personas, contacta directamente aquí',
      'reservas.title': 'Reservas',
      'reservas.sub': 'Dinos cuándo quieres que comience la magia',
      'reservas.nombre': 'Nombre completo',
      'reservas.tel': 'Teléfono',
      'reservas.email': 'Correo electrónico',
      'reservas.personas': 'Personas',
      'reservas.fecha': 'Fecha',
      'reservas.hora': 'Hora',
      'reservas.zona': 'Zona',
      'reservas.zona1': 'El Origen - Salón del Árbol',
      'reservas.zona2': 'The Lab - Zona de Barra y Atrio',
      'reservas.zona3': 'Horizonte NEUX - Terraza Acristalada',
      'reservas.zona4': 'Nébula - Salón Íntimo',
      'reservas.btn': 'Confirmar reserva',
      'reservas.ok': 'Tu reserva ha sido realizada con éxito. Revisa tu correo electrónico.',
      'home.work.title': 'Trabaja con Nosotros',
      'home.work.lead': 'Tu talento es el ingrediente que nos falta.',
      'home.work.p': 'Buscamos personas que no se conforman, que aman la técnica y disfrutan sorprendiendo a los demás. Ofrecemos un espacio donde tu pasión por la gastronomía puede brillar y evolucionar. ¿Te sumas al reto?',
      'home.work.cta': 'Enviar Curriculum',
      'trabaja.ok': '✔ Hemos recibido tu candidatura correctamente.',
      'trabaja.nombre': 'Nombre completo',
      'trabaja.email': 'Correo electrónico',
      'trabaja.telefono': 'Teléfono',
      'trabaja.mensaje': 'Cuéntanos sobre ti',
      'trabaja.cv': 'Subir currículum PDF',
      'eventos.nombre': 'Nombre',
      'eventos.apellidos': 'Apellidos',
      'eventos.email': 'Email',
      'eventos.telefono': 'Teléfono',
      'eventos.fecha': 'Fecha del evento',
      'eventos.fecha_placeholder': 'dd/mm/aaaa',
      'eventos.lugar': 'Lugar',
      'eventos.sel': 'Seleccionar',
      'eventos.lugar.rest': 'En el Restaurante',
      'eventos.lugar.ext': 'En el Exterior - Lugar elegido por el cliente',
      'eventos.hora': 'Hora del evento',
      'eventos.hora.manana': 'Mañana',
      'eventos.hora.tarde': 'Tarde',
      'eventos.hora.noche': 'Noche',
      'eventos.personas': 'Número aproximado de personas',
      'eventos.personas.20': 'Entre 20 y 30',
      'eventos.personas.31': 'Entre 31 y 50',
      'eventos.personas.50': 'Más de 50',
      'eventos.tipo': 'Tipo de evento',
      'eventos.tipo.empresa': 'Evento o comida de empresa',
      'eventos.tipo.boda': 'Boda',
      'eventos.tipo.comunion': 'Comunión',
      'eventos.tipo.cumple': 'Cumpleaños',
      'eventos.tipo.graduacion': 'Graduación',
      'eventos.tipo.baby': 'Baby shower',
      'eventos.tipo.bautizo': 'Bautizo',
      'eventos.exclusivo': '¿Quieres un espacio exclusivo?',
      'eventos.exclusivo.op': 'Espacio exclusivo / Zona reservada',
      'eventos.mensaje': 'Escríbenos tu idea',
      'eventos.enviar': 'Enviar'
    },
    en: {
      'nav.home': 'HOME',
      'nav.gastro': 'GASTRONOMY',
      'nav.cocktail': 'COCKTAILS',
      'nav.reservas': 'BOOKINGS',
      'nav.eventos': 'EVENTS',
      'nav.trabaja': 'WORK WITH US',
      'selector.autor': 'SIGNATURE DISHES',
      'selector.carta': 'MENU',
      'selector.menu': 'TASTING',
      'selector.novedades': 'NEWS',
      'reservas.title': 'Bookings',
      'reservas.sub': 'Tell us when you want the magic to start',
      'reservas.nombre': 'Full name',
      'reservas.tel': 'Phone',
      'reservas.email': 'Email',
      'reservas.personas': 'Guests',
      'reservas.fecha': 'Date',
      'reservas.hora': 'Time',
      'reservas.zona': 'Area',
      'reservas.zona1': 'El Origen - Tree Hall',
      'reservas.zona2': 'The Lab - Bar & Atrium',
      'reservas.zona3': 'Horizonte NEUX - Glass Terrace',
      'reservas.zona4': 'Nébula - Intimate Hall',
      'reservas.btn': 'Confirm booking',
      'reservas.ok': 'Your booking was successful. Check your email.',
      'home.hero.title': 'WELCOME<br>TO NEUX',
      'home.hero.cta': 'BOOK NOW',
      'home.local.origen.t': 'The Origin',
      'home.local.origen.d': 'The Tree Hall',
      'home.local.lab.t': '“The Lab”',
      'home.local.lab.d': 'Bar & Atrium',
      'home.local.nebula.t': '“Nebula”',
      'home.local.nebula.d': 'The Intimate Hall',
      'home.local.horizonte.t': 'NEUX Horizon',
      'home.local.horizonte.d': 'The Glass Terrace',
      'home.story.title': 'Our History',
      'home.story.p1': 'NEUX was not born in an office, nor was it the result of a conventional market study. It was born in a room full of books, coffee and dreams, as the final degree project of a passionate young woman who believed gastronomy could be something more.',
      'home.story.p2': 'What began as a final degree project — the challenge of fusing avant-garde cuisine with the warmth of authenticity — soon took on a life of its own. That “ideal project” became an obsession with detail, sleepless nights of creativity and the firm conviction that signature mixology and culinary technique could turn an ordinary moment into an unforgettable memory.',
      'home.story.p3': 'Today, NEUX is the materialization of that effort. It is the place where the freshness of a young idea meets product excellence, proving that when passion leads the way, academic projects become experiences you can taste.',
      'home.work.title': 'Work with Us',
      'home.work.lead': 'Your talent is the missing ingredient.',
      'home.work.p': 'We look for people who never settle, who love technique and enjoy surprising others. We offer a space where your passion for gastronomy can shine and grow. Are you joining the challenge?',
      'home.work.cta': 'Send Résumé',
      'trabaja.ok': '✔ We received your application successfully.',
      'trabaja.nombre': 'Full name',
      'trabaja.email': 'Email',
      'trabaja.telefono': 'Phone',
      'trabaja.mensaje': 'Tell us about you',
      'trabaja.cv': 'Upload PDF résumé',
      'eventos.nombre': 'First name',
      'eventos.apellidos': 'Last name',
      'eventos.email': 'Email',
      'eventos.telefono': 'Phone',
      'eventos.fecha': 'Event date',
      'eventos.fecha_placeholder': 'dd/mm/yyyy',
      'eventos.lugar': 'Venue',
      'eventos.sel': 'Select',
      'eventos.lugar.rest': 'At the restaurant',
      'eventos.lugar.ext': 'Off-site – client location',
      'eventos.hora': 'Event time',
      'eventos.hora.manana': 'Morning',
      'eventos.hora.tarde': 'Afternoon',
      'eventos.hora.noche': 'Evening',
      'eventos.personas': 'Approx. number of guests',
      'eventos.personas.20': 'Between 20 and 30',
      'eventos.personas.31': 'Between 31 and 50',
      'eventos.personas.50': 'More than 50',
      'eventos.tipo': 'Type of event',
      'eventos.tipo.empresa': 'Corporate event or business meal',
      'eventos.tipo.boda': 'Wedding',
      'eventos.tipo.comunion': 'First communion',
      'eventos.tipo.cumple': 'Birthday',
      'eventos.tipo.graduacion': 'Graduation',
      'eventos.tipo.baby': 'Baby shower',
      'eventos.tipo.bautizo': 'Baptism',
      'eventos.exclusivo': 'Do you want a private space?',
      'eventos.exclusivo.op': 'Private space / Reserved area',
      'eventos.mensaje': 'Tell us your idea',
      'eventos.enviar': 'Send',
      'cocteles.title': 'Our Cocktails',
      'cocteles.sin': 'Alcohol-Free',
      'cocteles.novedades': 'Weekly Specials',
      'cocteles.form.title': 'Celebrate your event at NEUX',
      'cocteles.form.sub': 'Elegance, exclusivity and premium gastronomic experience.',
      'cocteles.form.heading': 'Event request with cocktail menu',
      'cocteles.form.note': 'For groups under 20 people, contact directly here',
      'eventos.exito': 'Your event booking was successful. Check your email.'
    },
    pt: {
      'nav.home': 'INÍCIO',
      'nav.gastro': 'GASTRONOMIA',
      'nav.cocktail': 'COQUETELARIA',
      'nav.reservas': 'RESERVAS',
      'nav.eventos': 'EVENTOS',
      'nav.trabaja': 'TRABALHE CONOSCO',
      'selector.autor': 'PRATOS DE AUTOR',
      'selector.carta': 'CARTA',
      'selector.menu': 'DEGUSTAÇÃO',
      'selector.novedades': 'NOVIDADES',
      'reservas.title': 'Reservas',
      'reservas.sub': 'Diga-nos quando quer que a magia comece',
      'reservas.nombre': 'Nome completo',
      'reservas.tel': 'Telefone',
      'reservas.email': 'E-mail',
      'reservas.personas': 'Pessoas',
      'reservas.fecha': 'Data',
      'reservas.hora': 'Hora',
      'reservas.zona': 'Zona',
      'reservas.zona1': 'El Origen - Salão da Árvore',
      'reservas.zona2': 'The Lab - Bar e Átrio',
      'reservas.zona3': 'Horizonte NEUX - Terraço envidraçado',
      'reservas.zona4': 'Nébula - Salão Íntimo',
      'reservas.btn': 'Confirmar reserva',
      'reservas.ok': 'Sua reserva foi realizada com sucesso. Verifique seu e-mail.',
      'home.hero.title': 'BEM-VINDOS<br>À NEUX',
      'home.hero.cta': 'RESERVE AGORA',
      'home.local.origen.t': 'A Origem',
      'home.local.origen.d': 'O Salão da Árvore',
      'home.local.lab.t': '“The Lab”',
      'home.local.lab.d': 'Zona de Bar e Átrio',
      'home.local.nebula.t': '“Nébula”',
      'home.local.nebula.d': 'O Salão Íntimo',
      'home.local.horizonte.t': 'Horizonte NEUX',
      'home.local.horizonte.d': 'O Terraço Envidraçado',
      'home.story.title': 'Nossa História',
      'home.story.p1': 'A NEUX não nasceu num escritório, nem foi o resultado de um estudo de mercado convencional. Nasceu num quarto cheio de livros, café e sonhos, como o projeto final de uma jovem apaixonada que acreditava que a gastronomia podia ser algo mais.',
      'home.story.p2': 'O que começou como um trabalho de fim de curso — o desafio de fundir a cozinha de vanguarda com o calor do autêntico — ganhou vida própria. Esse “projeto ideal” tornou-se uma obsessão pelo detalhe, noites de criatividade sem descanso e a convicção de que a coquetelaria de autor e a técnica culinária podiam transformar um momento comum numa lembrança inesquecível.',
      'home.story.p3': 'Hoje, a NEUX é a materialização desse esforço. É o lugar onde a frescura de uma ideia jovem encontra a excelência do produto, mostrando que quando a paixão guia o caminho, projetos académicos tornam-se experiências que se podem saborear.',
      'home.work.title': 'Trabalhe Conosco',
      'home.work.lead': 'O seu talento é o ingrediente que nos falta.',
      'home.work.p': 'Procuramos pessoas que não se conformam, que amam a técnica e gostam de surpreender. Oferecemos um espaço onde a tua paixão pela gastronomia pode brilhar e evoluir. Juntas-te ao desafio?',
      'home.work.cta': 'Enviar Currículo',
      'trabaja.ok': '✔ Recebemos a sua candidatura.',
      'trabaja.nombre': 'Nome completo',
      'trabaja.email': 'E-mail',
      'trabaja.telefono': 'Telefone',
      'trabaja.mensaje': 'Fala-nos sobre ti',
      'trabaja.cv': 'Carregar currículo em PDF',
      'eventos.nombre': 'Nome',
      'eventos.apellidos': 'Apelidos',
      'eventos.email': 'E-mail',
      'eventos.telefono': 'Telefone',
      'eventos.fecha': 'Data do evento',
      'eventos.fecha_placeholder': 'dd/mm/aaaa',
      'eventos.lugar': 'Local',
      'eventos.sel': 'Selecionar',
      'eventos.lugar.rest': 'No restaurante',
      'eventos.lugar.ext': 'No exterior - local escolhido pelo cliente',
      'eventos.hora': 'Hora do evento',
      'eventos.hora.manana': 'Manhã',
      'eventos.hora.tarde': 'Tarde',
      'eventos.hora.noche': 'Noite',
      'eventos.personas': 'N.º aproximado de pessoas',
      'eventos.personas.20': 'Entre 20 e 30',
      'eventos.personas.31': 'Entre 31 e 50',
      'eventos.personas.50': 'Mais de 50',
      'eventos.tipo': 'Tipo de evento',
      'eventos.tipo.empresa': 'Evento ou refeição de empresa',
      'eventos.tipo.boda': 'Casamento',
      'eventos.tipo.comunion': 'Comunhão',
      'eventos.tipo.cumple': 'Aniversário',
      'eventos.tipo.graduacion': 'Graduação',
      'eventos.tipo.baby': 'Chá de bebê',
      'eventos.tipo.bautizo': 'Batizado',
      'eventos.exclusivo': 'Quer um espaço exclusivo?',
      'eventos.exclusivo.op': 'Espaço exclusivo / Zona reservada',
      'eventos.mensaje': 'Escreve-nos a tua ideia',
      'eventos.enviar': 'Enviar',
      'cocteles.title': 'Nossos Coquetéis',
      'cocteles.sin': 'Sem Álcool',
      'cocteles.novedades': 'Novidades da Semana',
      'cocteles.form.title': 'Celebre o seu evento na NEUX',
      'cocteles.form.sub': 'Elegância, exclusividade e experiência gastronómica premium.',
      'cocteles.form.heading': 'Pedido de evento com menu de coquetel',
      'cocteles.form.note': 'Para grupos com menos de 20 pessoas, contacte diretamente aqui',
      'eventos.exito': 'A reserva do seu evento foi realizada com sucesso. Verifique o seu e-mail.'
    }
  };

  // ADAPTACION: mapa automático por texto exacto (para platos, descripciones, alérgenos)
  const autoMap = {
    // Platos de autor
    'Solomillo “Ocaso del Bosque”': { en: 'Sirloin "Twilight Forest"', pt: 'Lombo “Crepúsculo da Floresta”' },
    'Salsa aterciopelada de frutos rojos': { en: 'Velvety red-berry sauce', pt: 'Molho aveludado de frutos vermelhos' },
    'Eterna Primavera': { en: 'Eternal Spring', pt: 'Primavera Eterna' },
    'Postre en forma de manzana': { en: 'Apple-shaped dessert', pt: 'Sobremesa em forma de maçã' },
    'Merluza “Jardín de Ocaso”': { en: 'Hake "Sunset Garden"', pt: 'Pescada “Jardim do Crepúsculo”' },
    'Velouté de zanahoria': { en: 'Carrot velouté', pt: 'Velouté de cenoura' },
    'Pera dorada de temporada': { en: 'Golden seasonal pear', pt: 'Pêra dourada da estação' },
    'Texturas dulces con pan de oro': { en: 'Sweet textures with gold leaf', pt: 'Texturas doces com folha de ouro' },

    // Carta entrantes
    'Tacos de Atún Rojo y Mango': { en: 'Bluefin Tuna & Mango Tacos', pt: 'Tacos de Atum Vermelho e Manga' },
    'Wantán crujiente y aliño cítrico': { en: 'Crispy wonton with citrus dressing', pt: 'Wantan crocante com molho cítrico' },
    'Esencia de Tomate de Huerto': { en: 'Garden Tomato Essence', pt: 'Essência de Tomate da Horta' },
    'Nieve de mozzarella · Vegetariano': { en: 'Mozzarella snow · Vegetarian', pt: 'Neve de mozzarella · Vegetariano' },
    'Croquetas de Tradición': { en: 'Traditional Croquettes', pt: 'Croquetes de Tradição' },
    'Velo ibérico y cremosidad interior': { en: 'Iberian ham veil and creamy center', pt: 'Véu ibérico e cremosidade interna' },
    'Tartaletas de Gruyère y Setas': { en: 'Gruyère & Mushroom Tartlets', pt: 'Tartelettes de Gruyère e Cogumelos' },
    'Hojaldre fino · Vegetariano': { en: 'Delicate puff pastry · Vegetarian', pt: 'Folhado delicado · Vegetariano' },

    // Principales
    'Filete Mignon en Corona de Langostinos': { en: 'Filet Mignon with Prawn Crown', pt: 'Filet Mignon com Coroa de Camarões' },
    'Solomillo de res, langostinos al grill y emulsión de eneldo.': { en: 'Beef tenderloin, grilled prawns and dill emulsion.', pt: 'Filé de novilho, camarões grelhados e emulsão de endro.' },
    'Cordon Bleu de Ave en Costra Dorada': { en: 'Golden-Crust Chicken Cordon Bleu', pt: 'Cordon Bleu de Ave em Crosta Dourada' },
    'Suprema de ave, jamón serrano, puré de seda y velouté de mostaza.': { en: 'Chicken supreme, serrano ham, silk puree and mustard velouté.', pt: 'Supremo de ave, presunto serrano, purê sedoso e velouté de mostarda.' },
    'Bogavante sobre Risotto de Cítricos': { en: 'Lobster over Citrus Risotto', pt: 'Lavagante sobre Risoto de Cítricos' },
    'Cola de bogavante braseada, risotto cremoso al limón y flores orgánicas.': { en: 'Braised lobster tail, creamy lemon risotto and organic flowers.', pt: 'Cauda de lavagante braseada, risoto cremoso de limão e flores orgânicas.' },
    'Risotto de Gamba y Teja de Parmesano': { en: 'Prawn Risotto with Parmesan Tuile', pt: 'Risoto de Camarão e Telha de Parmesão' },
    'Arroz meloso de marisco, gamba roja al punto y crujiente de queso parmesano.': { en: 'Creamy seafood rice, perfectly cooked red prawn and crispy parmesan.', pt: 'Arroz cremoso de marisco, camarão vermelho no ponto e crocante de parmesão.' },

    // Postres
    'Panna Cotta de Arándanos y Terciopelo Blanco': { en: 'Blueberry Panna Cotta with White Velvet', pt: 'Panna Cotta de Mirtilos e Veludo Branco' },
    'Base cremosa de vainilla de Papantla, coulis de frutos del bosque y encaje de azúcar.': { en: 'Creamy Papantla vanilla base, berry coulis and sugar lace.', pt: 'Base cremosa de baunilha de Papantla, coulis de frutos vermelhos e renda de açúcar.' },
    'Domo de Mango y Crumble de Mantequilla': { en: 'Mango Dome with Butter Crumble', pt: 'Domo de Manga com Crumble de Manteiga' },
    'Mousse de mango premium sobre tierra de galleta artesanal y flores orgánicas.': { en: 'Premium mango mousse on artisan cookie soil and organic flowers.', pt: 'Mousse de manga premium sobre terra de bolacha artesanal e flores orgânicas.' },
    'Trifásico de Mascarpone y Cerezas Bruna': { en: 'Mascarpone & Black Cherry Trifle', pt: 'Trifle de Mascarpone e Cerejas Bruna' },
    'Capas de mousse de mascarpone, confitura de cereza negra y tierra de galleta artesanal.': { en: 'Layers of mascarpone mousse, black cherry jam and cookie soil.', pt: 'Camadas de mousse de mascarpone, compota de cereja negra e terra de bolacha.' },
    'Red Velvet Imperial con Fresas del Huerto': { en: 'Imperial Red Velvet with Garden Strawberries', pt: 'Red Velvet Imperial com Morangos da Horta' },
    'Bizcocho aterciopelado de cacao, crema ligera de queso y fresas naturales.': { en: 'Velvety cocoa sponge, light cream cheese and fresh strawberries.', pt: 'Bolo aveludado de cacau, creme leve de queijo e morangos frescos.' },

    // Cócteles (ejemplos principales)
    'Sweet Heart Fizz': { en: 'Sweet Heart Fizz', pt: 'Sweet Heart Fizz' },
    'Cóctel vibrante y elegante de color rojo intenso.': { en: 'Vibrant, elegant deep-red cocktail.', pt: 'Coquetel vibrante e elegante de vermelho intenso.' },
    'Bramble del Bosque': { en: 'Forest Bramble', pt: 'Bramble da Floresta' },
    'Refrescante, servido sobre hielo picado.': { en: 'Refreshing, served over crushed ice.', pt: 'Refrescante, servido sobre gelo picado.' },
    'Exotic Twist': { en: 'Exotic Twist', pt: 'Exotic Twist' },
    'Variante exótica con fruta de la pasión.': { en: 'Exotic twist with passion fruit.', pt: 'Versão exótica com maracujá.' },
    'Piña Colada Premium': { en: 'Premium Piña Colada', pt: 'Piña Colada Premium' },
    'Clásico tropical de textura cremosa.': { en: 'Tropical classic with creamy texture.', pt: 'Clássico tropical de textura cremosa.' },
    'Whiskey Smash': { en: 'Whiskey Smash', pt: 'Whiskey Smash' },
    'Robusto y refrescante con hielo crushed.': { en: 'Robust and refreshing over crushed ice.', pt: 'Robusto e refrescante com gelo picado.' },
    'Tropical Electric': { en: 'Tropical Electric', pt: 'Tropical Electric' },
    'Azul turquesa servido en vaso highball.': { en: 'Turquoise blue, served in a highball.', pt: 'Azul turquesa, servido em copo highball.' },

    // Alérgenos genéricos
    'Alérgenos:': { en: 'Allergens:', pt: 'Alérgenos:' },
    'Trazas:': { en: 'Traces:', pt: 'Traços:' },
    'Moluscos.': { en: 'Molluscs.', pt: 'Moluscos.' },
    'Pescado y crustáceos.': { en: 'Fish and shellfish.', pt: 'Peixe e crustáceos.' },
    'Lácteos y Frutos de cáscara.': { en: 'Dairy and nuts.', pt: 'Laticínios e frutos secos.' },
    'Gluten.': { en: 'Gluten.', pt: 'Glúten.' },
    'Alcohol': { en: 'Alcohol', pt: 'Álcool' },
    'Frutos de cáscara': { en: 'Nuts', pt: 'Frutos secos' },
    'Sulfitos': { en: 'Sulphites', pt: 'Sulfitos' },
    'Sésamo': { en: 'Sesame', pt: 'Sésamo' },
    'Huevos': { en: 'Eggs', pt: 'Ovos' },
    'Mostaza': { en: 'Mustard', pt: 'Mostarda' },
    'Soja': { en: 'Soy', pt: 'Soja' },
    'Colorantes (E-133)': { en: 'Colourings (E-133)', pt: 'Corantes (E-133)' },
    'Frutos de cáscara.': { en: 'Nuts.', pt: 'Frutos secos.' },
    'Alcohol y Huevo': { en: 'Alcohol and Egg', pt: 'Álcool e Ovo' },
    'Alcohol y Lácteos': { en: 'Alcohol and Dairy', pt: 'Álcool e Laticínios' },
    'Alcohol, Sésamo, Sulfitos': { en: 'Alcohol, Sesame, Sulphites', pt: 'Álcool, Sésamo, Sulfitos' },
    'Alérgenos: Alcohol': { en: 'Allergens: Alcohol', pt: 'Alérgenos: Álcool' },
    'Trazas: Frutos de cáscara': { en: 'Traces: Nuts', pt: 'Traços: Frutos secos' }
  };

  // Textos home
  autoMap['BIENVENIDOS'] = { en: 'WELCOME', pt: 'BEM-VINDOS' };
  autoMap['A NEUX'] = { en: 'TO NEUX', pt: 'À NEUX' };
  autoMap['Nuestra Historia'] = { en: 'Our History', pt: 'Nossa História' };
  autoMap['Trabaja con Nosotros'] = { en: 'Work with Us', pt: 'Trabalhe Conosco' };
  autoMap['Tu talento es el ingrediente que nos falta.'] = { en: 'Your talent is the missing ingredient.', pt: 'O seu talento é o ingrediente que nos falta.' };
  Object.assign(autoMap, {
    Postres: { en: 'Desserts', pt: 'Sobremesas' },
    Entrantes: { en: 'Starters', pt: 'Entradas' },
    Principales: { en: 'Mains', pt: 'Pratos principais' },
    Carta: { en: 'Menu', pt: 'Carta' },
    Menú: { en: 'Menu', pt: 'Menu Degustação' },
    Novedades: { en: 'News', pt: 'Novidades' },
    'Platos de autor': { en: 'Signature dishes', pt: 'Pratos de autor' },
    GASTRONOMÍA: { en: 'GASTRONOMY', pt: 'GASTRONOMIA' },
    COCTELERÍA: { en: 'COCKTAILS', pt: 'COQUETELARIA' },
    RESERVAS: { en: 'BOOKINGS', pt: 'RESERVAS' },
    EVENTOS: { en: 'EVENTS', pt: 'EVENTOS' },
    'TRABAJA CON NOSOTROS': { en: 'WORK WITH US', pt: 'TRABALHE CONOSCO' },
    'NUESTROS CÓCTELES': { en: 'OUR COCKTAILS', pt: 'NOSSOS COQUETÉIS' },
    'NOVEDADES SEMANALES': { en: 'WEEKLY SPECIALS', pt: 'NOVIDADES DA SEMANA' },
    'NUESTRAS NOVEDADES': { en: 'OUR NEWS', pt: 'NOSSAS NOVIDADES' },
    'NUESTRO MENÚ': { en: 'OUR MENU', pt: 'NOSSO MENU' },
    BIENVENIDOS: { en: 'WELCOME', pt: 'BEM-VINDOS' },
    'A NEUX': { en: 'TO NEUX', pt: 'À NEUX' },
    'RESERVA AHORA': { en: 'BOOK NOW', pt: 'RESERVE AGORA' },
    'BIENVENIDOS A NEUX': { en: 'WELCOME TO NEUX', pt: 'BEM-VINDOS À NEUX' },
    'NUESTRA HISTORIA': { en: 'OUR HISTORY', pt: 'NOSSA HISTÓRIA' },
    'Trabaja con Nosotros': { en: 'Work with Us', pt: 'Trabalhe Conosco' },
    '¿Te sumas al reto?': { en: 'Are you joining the challenge?', pt: 'Junta-se ao desafio?' },
    'Enviar Curriculum': { en: 'Send Résumé', pt: 'Enviar Currículo' },
    'Menú Degustación': { en: 'Tasting Menu', pt: 'Menu Degustação' }
  });

  // Párrafos principales de historia/trabaja (texto exacto)
  autoMap[
    'NEUX no nació en una oficina, ni fue el resultado de un estudio de mercado convencional. Nació en una habitación llena de libros, café y sueños, como el proyecto final de grado de una joven apasionada que creía que la gastronomía podía ser algo más.'
  ] = {
    en: 'NEUX was not born in an office, nor was it the result of a conventional market study. It was born in a room full of books, coffee and dreams, as the final degree project of a passionate young woman who believed gastronomy could be something more.',
    pt: 'A NEUX não nasceu num escritório, nem foi o resultado de um estudo de mercado convencional. Nasceu num quarto cheio de livros, café e sonhos, como o projeto final de uma jovem apaixonada que acreditava que a gastronomia podia ser algo mais.'
  };

  autoMap[
    'Lo que comenzó como una trabajo de fin de grado — el desafío de fusionar la cocina de vanguardia con la calidez de lo auténtico — pronto cobró vida propia. Ese "proyecto ideal" se convirtió en una obsesión por el detalle, en noches de creatividad sin descanso y en la firme convicción de que la coctelería de autor y la técnica culinaria podían transformar un momento ordinario en un recuerdo imborrable.'
  ] = {
    en: 'What began as a final degree project — the challenge of fusing avant-garde cuisine with the warmth of authenticity — soon took on a life of its own. That “ideal project” became an obsession with detail, sleepless nights of creativity and the firm conviction that signature mixology and culinary technique could turn an ordinary moment into an unforgettable memory.',
    pt: 'O que começou como um trabalho de fim de curso — o desafio de fundir a cozinha de vanguarda com o calor do autêntico — ganhou vida própria. Esse “projeto ideal” tornou-se uma obsessão pelo detalhe, noites de criatividade sem descanso e a convicção de que a coquetelaria de autor e a técnica culinária podiam transformar um momento comum numa lembrança inesquecível.'
  };

  autoMap[
    'Hoy, NEUX es la materialización de ese esfuerzo. Es el lugar donde la frescura de una idea joven se encuentra con la excelencia del producto, demostrando que cuando la pasión guía el camino, los proyectos académicos se convierten en experiencias que se pueden saborear.'
  ] = {
    en: 'Today, NEUX is the materialization of that effort. It is the place where the freshness of a young idea meets product excellence, proving that when passion leads the way, academic projects become experiences you can taste.',
    pt: 'Hoje, a NEUX é a materialização desse esforço. É o lugar onde a frescura de uma ideia jovem encontra a excelência do produto, mostrando que quando a paixão guia o caminho, projetos académicos tornam-se experiências que se podem saborear.'
  };

  autoMap[
    'Buscamos personas que no se conforman, que aman la técnica y disfrutan sorprendiendo a los demás. Ofrecemos un espacio donde tu pasión por la gastronomía puede brillar y evolucionar. ¿Te sumas al reto?'
  ] = {
    en: 'We look for people who never settle, who love technique and enjoy surprising others. We offer a space where your passion for gastronomy can shine and grow. Are you joining the challenge?',
    pt: 'Procuramos pessoas que não se conformam, que amam a técnica e gostam de surpreender. Oferecemos um espaço onde a tua paixão pela gastronomia pode brilhar e evoluir. Juntas-te ao desafio?'
  };

  // Siempre arrancamos en español salvo que llegue un parámetro ?lang=...
  const urlLangParam = new URLSearchParams(window.location.search).get('lang');
  let current = urlLangParam || defaultLang;

  const remoteCache = new Map(); // key: lang||text

  async function translateRemote(text, lang) {
    const cacheKey = `${lang}::${text}`;
    if (remoteCache.has(cacheKey)) return remoteCache.get(cacheKey);
    try {
      const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=es&tl=${lang}&dt=t&q=${encodeURIComponent(
        text
      )}`;
      const res = await fetch(url);
      const data = await res.json();
      const translated = data?.[0]?.map((chunk) => chunk[0]).join('') || text;
      remoteCache.set(cacheKey, translated);
      return translated;
    } catch (e) {
      return text;
    }
  }

  // guarda texto original si no existe
  function ensureOriginalMarkers() {
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_ELEMENT, null);
    while (walker.nextNode()) {
      const el = walker.currentNode;
      if (el.children.length === 0 && el.textContent && el.textContent.trim()) {
        if (!el.dataset.i18nOrig) {
          el.dataset.i18nOrig = el.innerHTML.trim();
        }
      }
    }
  }

  async function applyLang(lang) {
    current = lang;
    localStorage.setItem(LANG_KEY, lang);
    document.documentElement.lang = lang;
    ensureOriginalMarkers();
    document.querySelectorAll('form input[name="lang"]').forEach((el) => {
      el.value = lang;
    });

    const resolveText = async (key, origText) => {
      if (key && dict[lang]?.[key]) return dict[lang][key];
      if (origText && autoMap[origText]) return autoMap[origText][lang];
      return translateRemote(origText || '', lang);
    };

    const translateAndSet = async (el, origText) => {
      const val = await resolveText(el.dataset.i18nKey, origText || el.textContent.trim());
      if (!val) return;
      if (val.includes('<br')) {
        el.innerHTML = val;
      } else {
        el.textContent = val;
      }
    };

    const jobs = [];
    document.querySelectorAll('[data-i18n-key]').forEach((el) => {
      const orig = el.dataset.i18nOrig || el.textContent.trim();
      jobs.push(translateAndSet(el, orig));
    });

    // elementos sin clave explícita pero con original guardado
    document.querySelectorAll('[data-i18n-orig]').forEach((el) => {
      const orig = el.dataset.i18nOrig;
      jobs.push(translateAndSet(el, orig));
    });

    await Promise.all(jobs);
    const placeholderJobs = [];
    document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
      const key = el.dataset.i18nPlaceholder;
      const orig = el.dataset.i18nOrigPlaceholder || el.placeholder || '';
      placeholderJobs.push(
        resolveText(key, orig).then((value) => {
          if (value) {
            el.placeholder = value;
            el.dataset.i18nOrigPlaceholder = orig;
          }
        })
      );
    });
    const ariaJobs = [];
    document.querySelectorAll('[data-i18n-aria]').forEach((el) => {
      const key = el.dataset.i18nAria;
      const orig = el.getAttribute('aria-label') || '';
      ariaJobs.push(
        resolveText(key, orig).then((value) => {
          if (value) el.setAttribute('aria-label', value);
        })
      );
    });
    const announceJobs = [];
    document.querySelectorAll('[data-i18n-announce]').forEach((el) => {
      const key = el.dataset.i18nAnnounce;
      const orig = el.dataset.announce || '';
      announceJobs.push(
        resolveText(key, orig).then((value) => {
          if (value) el.dataset.announce = value;
        })
      );
    });
    const valueJobs = [];
    document.querySelectorAll('[data-i18n-value]').forEach((el) => {
      const key = el.dataset.i18nValue;
      const orig = el.value || '';
      valueJobs.push(
        resolveText(key, orig).then((value) => {
          if (value) el.value = value;
        })
      );
    });
    await Promise.all([...placeholderJobs, ...ariaJobs, ...announceJobs, ...valueJobs]);
    const btnLabel = document.querySelector('.lang-current');
    if (btnLabel) btnLabel.textContent = { es: 'Español', en: 'Inglés', pt: 'Portugués' }[lang] || 'Idioma';
    document
      .querySelectorAll('.lang-option input[type="radio"]')
      .forEach((r) => (r.checked = r.value === lang));
    window.dispatchEvent(new CustomEvent('neux:lang-change', { detail: { lang } }));

    // ADAPTACION: traducción por texto exacto
    const translateNode = (node) => {
      const raw = (node.textContent || '').trim();
      const txt = raw.replace(/\s+/g, ' ');
      if (!txt) return;
      const entry = autoMap[txt];
      if (entry && entry[lang]) {
        node.textContent = entry[lang];
      }
    };
    // recorrer textos en elementos con data-i18n-auto (si se añadieran)
    document.querySelectorAll('[data-i18n-auto]').forEach((el) => translateNode(el));
    // fallback: intentar traducir elementos de texto habituales
    document
      .querySelectorAll('h1,h2,h3,h4,p,span,li,option,button,div,strong,small,label,a')
      .forEach((el) => translateNode(el));
  }

  function init() {
    const btn = document.querySelector('.lang-button');
    const menu = document.querySelector('.lang-menu');
    if (!btn || !menu) {
      applyLang(current);
      return;
    }
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      menu.classList.toggle('open', !expanded);
    });
    document.addEventListener('click', () => {
      btn.setAttribute('aria-expanded', 'false');
      menu.classList.remove('open');
    });
    menu.addEventListener('click', (e) => e.stopPropagation());
    menu.querySelectorAll('input[type="radio"]').forEach((input) => {
      input.addEventListener('change', () => applyLang(input.value));
    });
    applyLang(current);
  }

  document.addEventListener('DOMContentLoaded', init);
})();
