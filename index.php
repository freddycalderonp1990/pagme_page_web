<?php
require_once __DIR__ . '/config/session.php';

if (empty($_SESSION['contact_csrf_token'])) {
  $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
}

$contactCsrfToken = $_SESSION['contact_csrf_token'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>UnderPro PagMe</title>


  <meta name="description"
    content="PagMe es una aplicación móvil y web para registrar préstamos, cobros y pagos de manera rápida y segura. Controla tus finanzas personales o de tu negocio fácilmente, sin ser un banco ni intermediario.">
  <meta name="keywords"
    content="app de préstamos, registro de préstamos, control de cobros, app para préstamos, app de finanzas, control de pagos, aplicación de cobros, registro de deudas, finanzas personales, gestión de préstamos, PagMe Ecuador, app de control financiero, préstamos y cobros, app para negocios pequeños, app registro de deudas">
  <meta property="og:title" content="PagMe - App para registro de préstamos y cobros">
  <meta property="og:description"
    content="Lleva el control de préstamos, cobros y pagos fácilmente con PagMe. Tu app para gestionar finanzas personales y de negocio.">
  <meta property="og:image" content="https://underpropagme.xyz/assets/img/hero-img.png">
  <meta property="og:url" content="https://underpropagme.xyz/">
  <meta name="twitter:card" content="summary_large_image">


  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: Feb 22 2025 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->


  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1104357063283100"
    crossorigin="anonymous"></script>


</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.php" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">UnderPro</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Inicio</a></li>
          <li><a href="#about">Acerca de</a></li>
          <li><a href="#services">Servicios</a></li>
          <li><a href="#pricing">Precios</a></li>
          <li><a href="#faq-2">FAQ</a></li>
          <li><a href="#contact">Contactos</a></li>
          <li><a href="politica-privacidad.html">Política de Privacidad</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="#about">PagMe</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
            <h1>Mejores soluciones para su negocio</h1>
            <p>Somos UnderPro, un equipo de diseñadores y desarrolladores talentosos enfocados en crear aplicaciones
              móviles modernas, rápidas y seguras. Combinamos diseño intuitivo con tecnologías como Bootstrap y
              frameworks multiplataforma para ofrecer experiencias digitales que conectan a los usuarios con soluciones
              prácticas e innovadoras. Con proyectos como PagMe, una app para registrar préstamos, demostramos nuestro
              compromiso con la calidad y la innovación en el desarrollo móvil.</p>
            <div class="d-flex">
              <a href="#about" class="btn-get-started">PagMe</a>
              <a href="https://www.youtube.com/watch?v=IglmKH6_rB4&list=PLY9us4vySZqABcXNkXA4_iJHv9YVXPpg3&index=2"
                class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Ver
                  Video</span></a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
            <img src="assets/img/hero-img.png" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->


    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Sobre Nosotros</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p>
              En UnderPro transformamos ideas en soluciones digitales de alto impacto. Somos un equipo especializado en
              el diseño y desarrollo de aplicaciones móviles, enfocados en crear productos modernos, rápidos y fáciles
              de usar. Nuestra misión es brindar experiencias que combinen tecnología, creatividad y funcionalidad,
              siempre adaptadas a las necesidades de cada cliente.
            </p>
            <ul>
              <li><i class="bi bi-check2-circle"></i> <span> Innovación constante: utilizamos frameworks y herramientas
                  de última generación como Bootstrap y multiplataforma..</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Diseño atractivo y funcional: interfaces modernas que
                  conquistan a los usuarios.</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Experiencia comprobada: con proyectos como PagMe,
                  demostramos nuestro compromiso con la calidad y la seguridad.</span></li>
            </ul>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <p> Diseñamos y desarrollamos apps intuitivas, rápidas y seguras que potencian tu negocio. Utilizamos lo
              mejor en tecnología, combinando Bootstrap, frameworks multiplataforma y soluciones de vanguardia, lo que
              garantiza que cada producto sea moderno, escalable y altamente funcional. </p>
            <a href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro"
              class="read-more"><span>PagMe</span><i class="bi bi-arrow-right"></i></a>
          </div>

        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us light-background" data-builder="section">

      <div class="container-fluid">

        <div class="row gy-4">

          <div class="col-lg-7 d-flex flex-column justify-content-center order-2 order-lg-1">

            <div class="content px-xl-5" data-aos="fade-up" data-aos-delay="100">
              <h3><span></span><strong>¿Por Qué Elegirnos?</strong></h3>
              <p>
                En UnderPro nos especializamos en el desarrollo móvil y en crear experiencias digitales que conectan con
                las personas. Apostamos por la innovación, el diseño atractivo y la mejor tecnología, para ofrecer
                soluciones que marcan la diferencia. </p>
            </div>

            <div class="faq-container px-xl-5" data-aos="fade-up" data-aos-delay="200">

              <div class="faq-item faq-active">

                <h3><span>01</span> Tecnología de Vanguardia</h3>
                <div class="faq-content">
                  <p>Usamos las herramientas más modernas: Bootstrap, frameworks multiplataforma y servicios en la nube,
                    lo que asegura aplicaciones rápidas, seguras y escalables.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3><span>02</span> Diseño Intuitivo y Atractivo</h3>
                <div class="faq-content">
                  <p> Cada interfaz que desarrollamos está pensada para ser simple, elegante y funcional, mejorando la
                    experiencia de tus clientes.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3><span>03</span> Compromiso con la Calidad</h3>
                <div class="faq-content">
                  <p>Acompañamos a nuestros clientes en todo el proceso, garantizando que cada proyecto cumpla con los
                    más altos estándares de innovación y usabilidad.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div>

          <div class="col-lg-5 order-1 order-lg-2 why-us-img">
            <img src="assets/img/why-us.png" class="img-fluid" alt="" data-aos="zoom-in" data-aos-delay="100">
          </div>
        </div>

      </div>

    </section><!-- /Why Us Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">

          <div class="col-lg-6 d-flex align-items-center">
            <img src="assets/img/illustration/illustration-10.webp" class="img-fluid" alt="">
          </div>

          <div class="col-lg-6 pt-4 pt-lg-0 content">

            <h3>Nuestras Habilidades</h3>
            <p class="fst-italic">
              En UnderPro dominamos las principales tecnologías para el desarrollo móvil y web, lo que nos permite crear
              soluciones rápidas, seguras y escalables.
            </p>

            <div class="skills-content skills-animation">

              <div class="progress">
                <span class="skill"><span>FLUTTER</span> <i class="val">100%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0"
                    aria-valuemax="100"></div>
                </div>
              </div><!-- End Skills Item -->

              <div class="progress">
                <span class="skill"><span>APIs REST</span> <i class="val">95%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                  </div>
                </div>
              </div><!-- End Skills Item -->

              <div class="progress">
                <span class="skill"><span>JavaScript</span> <i class="val">85%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                  </div>
                </div>
              </div><!-- End Skills Item -->

              <div class="progress">
                <span class="skill"><span>PHP/MySQL</span> <i class="val">95%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                  </div>
                </div>
              </div><!-- End Skills Item -->


              <div class="progress">
                <span class="skill"><span>Bootstrap/CSS</span> <i class="val">90%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100">
                  </div>
                </div>
              </div><!-- End Skills Item -->




            </div>

          </div>
        </div>

      </div>

    </section><!-- /Skills Section -->

    <!-- Services Section -->
    <section id="services" class="services section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Nuestros Servicios</h2>
        <p>En UnderPro ofrecemos soluciones digitales que combinan diseño atractivo, desarrollo ágil y tecnología de
          vanguardia.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-activity icon"></i></div>
              <h4><a href="" class="stretched-link">Desarrollo de Aplicaciones Móviles</a></h4>
              <p>Creamos apps multiplataforma con Flutter, rápidas, seguras y fáciles de usar, disponibles tanto en
                Android como en iOS.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-bounding-box-circles icon"></i></div>
              <h4><a href="" class="stretched-link">Desarrollo Web y Backend</a></h4>
              <p>Diseñamos sistemas robustos con PHP, MySQL y Node.js, adaptados a las necesidades de cada negocio.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-calendar4-week icon"></i></div>
              <h4><a href="" class="stretched-link">Diseño UI/UX Moderno</a></h4>
              <p>Construimos interfaces intuitivas y atractivas que mejoran la experiencia del usuario y refuerzan la
                identidad de tu marca.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-broadcast icon"></i></div>
              <h4><a href="" class="stretched-link">Integración de APIs y Servicios</a></h4>
              <p>Conectamos tus aplicaciones con APIs externas, pasarelas de pago y servicios en la nube, garantizando
                escalabilidad y seguridad.</p>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->


    <!-- Work Process Section -->
    <section id="work-process" class="work-process section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Proceso de trabajo</h2>
        <p>En UnderPro seguimos un proceso ágil y transparente para asegurar que cada proyecto cumpla con los más altos
          estándares de calidad.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/steps/steps-1.webp" alt="Step 1" class="img-fluid" loading="lazy">
              </div>
              <div class="steps-content">
                <div class="steps-number">01</div>
                <h3>Descubrimiento &amp; Planificación</h3>
                <p>Analizamos tus necesidades, definimos los objetivos del proyecto y diseñamos una estrategia clara
                  para alcanzar los mejores resultados.</p>
                <div class="steps-features">
                  <div class="feature-item">

                    <span>🔍 Investigación de mercado → Identificamos tendencias y oportunidades.</span>
                  </div>
                  <div class="feature-item">

                    <span>📊 Análisis de datos → Estudiamos la información clave para definir la estrategia.</span>
                  </div>
                  <div class="feature-item">

                    <span>💬 Retroalimentación de usuarios → Recogemos insights reales para orientar el proyecto.</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/steps/steps-2.webp" alt="Step 2" class="img-fluid" loading="lazy">
              </div>
              <div class="steps-content">
                <div class="steps-number">02</div>
                <h3>Diseño &amp; Desarrollo</h3>
                <p>Creamos interfaces atractivas con UI/UX modernos y desarrollamos la solución con Flutter, PHP y
                  tecnologías de vanguardia para garantizar calidad y escalabilidad.</p>
                <div class="steps-features">
                  <div class="feature-item">

                    <span>🎨 Prototipado UI/UX → Creamos interfaces atractivas y fáciles de usar.</span>
                  </div>
                  <div class="feature-item">

                    <span>⚡ Desarrollo ágil → Construimos con Flutter, PHP y tecnologías modernas.</span>
                  </div>
                  <div class="feature-item">

                    <span>🔗 Integración de servicios → APIs, pagos y sistemas externos conectados.</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/steps/steps-3.webp" alt="Step 3" class="img-fluid" loading="lazy">
              </div>
              <div class="steps-content">
                <div class="steps-number">03</div>
                <h3>Pruebas &amp; Entrega</h3>
                <p>Realizamos pruebas de seguridad, rendimiento y usabilidad antes de lanzar el producto final,
                  asegurando que esté listo para el mercado.</p>
                <div class="steps-features">
                  <div class="feature-item">

                    <span>✅ Pruebas de calidad → Validamos rendimiento, seguridad y usabilidad.</span>
                  </div>
                  <div class="feature-item">

                    <span>🔄 Ajustes finales → Refinamos cada detalle antes de la entrega.</span>
                  </div>
                  <div class="feature-item">

                    <span>🚀 Lanzamiento al mercado → Publicación y soporte en producción.</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

        </div>

      </div>

    </section><!-- /Work Process Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section dark-background">

      <img src="assets/img/bg/bg-8.webp" alt="">

      <div class="container">

        <div class="row" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-9 text-center text-xl-start">
            <h3>Confía tus ideas a UnderPro</h3>
            <p>Somos especialistas en desarrollo móvil. Combinamos diseño moderno y tecnología de punta para crear
              aplicaciones como PagMe, pensadas para facilitar tu día a día.</p>
          </div>
          <div class="col-xl-3 cta-btn-container text-center">
            <a class="cta-btn align-middle"
              href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro" target="_blank"
              rel="noopener noreferrer">
              PagMe
            </a>
          </div>
        </div>

      </div>

    </section><!-- /Call To Action Section -->



    <!-- Pricing Section -->


    <?php include 'pricing.php'; ?>


    <!-- /Pricing Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Testimonios</h2>
        <p></p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="">
                <h3>Jonny Coquinche</h3>
                <h4>Usuario</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Genial, se lo recomiendo, una aplicación muy fácil de usar, sobre todo muy útil, me funciona al
                    100%, puedo llevar el control de mis préstamos fácil y sencillo... Lo mejor de todo es que es gratis
                    y para ganar más días solo se tiene que mirar algunas publicidades de unos segundos... Una
                    aplicación que le facilitará la vida</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="">
                <h3>Gabriela Moreno</h3>
                <h4>Usuario</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>A sido la mejor herramienta de mi empresa, sin duda alguna se adapta a todas mis necesidades,
                    tomando en cuenta que he probado muchas appss similares y ninguna me había facilitado el trabajo
                    como esta app, la recomiendo al 100%</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Usuario</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Probé varias aplicaciones y esta tiene una interfaz de usuario muy amigable y en general tiene
                    opciones de consulta y reporte muy útiles.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="">
                <h3>Usuario de Google</h3>
                <h4></h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Muy buena aplicacion. Ayuda mucho en la facilidad de los cobros, nos muestra los pagos del dia,
                    y las ganancian q obtenemos. Cada dia para asi tener en cuenta cuanto recibimo diarios.. Muy
                    buena.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="">
                <h3>Juan Mejía </h3>
                <h4>usuario</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Excelente aplicación tiene todo lo que necesito para mi trabajo y los administradores te ayudan
                    a resolver cualquier inconveniente e inquietudes que tienes 100% recomendable.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Faq 2 Section -->
    <section id="faq-2" class="faq-2 section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Preguntras Frecuentes</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-10">

            <div class="faq-container">

              <!-- FAQ 01 -->
              <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>¿Cómo recupero mi cuenta?</h3>
                <div class="faq-content">
                  <p>Para recuperar tu cuenta puedes escribirnos a nuestro número de <b>WhatsApp</b>.
                    Solo necesitamos que nos envíes el <b>nombre o código de tu empresa</b>, validaremos la información
                    y te ayudaremos de inmediato con la recuperación.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- FAQ 02 -->
              <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>¿Puedo usar la aplicación móvil gratis?</h3>
                <div class="faq-content">
                  <p>Sí, puedes usar la aplicación de manera gratuita, aunque incluye anuncios.<br>
                    Al comenzar dispones de <b>30 días de acceso total</b>, y puedes ganar días adicionales visualizando
                    anuncios en la opción <i>“Ganar días”</i>.<br>
                    De esta forma podrás seguir usando la app gratis, pero con algunas <b>limitaciones en las funciones
                      premium</b>.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- FAQ 03 -->
              <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>¿Qué pasa si compro la aplicación?</h3>
                <div class="faq-content">
                  <p>Al comprar la aplicación obtendrás <b>acceso total a todas las funciones sin restricciones</b>.<br>
                    Se eliminarán los anuncios y podrás disfrutar de la app <b>sin límites de uso ni
                      interrupciones</b>.<br>
                    Además, tendrás acceso a todas las <b>opciones premium</b>, recibirás <b>actualizaciones
                      prioritarias</b> y una experiencia más rápida y estable.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- FAQ 04 -->
              <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>¿Cómo funciona el periodo de prueba?</h3>
                <div class="faq-content">
                  <p>Al registrarte recibirás automáticamente <b>30 días de acceso completo</b> a todas las funciones de
                    la aplicación.<br>
                    Durante este periodo puedes probar sin restricciones todas las herramientas.<br>
                    Finalizado el periodo, podrás seguir utilizando la app en su versión gratuita con anuncios o acceder
                    al plan premium para mantener todas las funciones activas.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- FAQ 05 -->
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>¿Mis datos están seguros en la aplicación?</h3>
                <div class="faq-content">
                  <p>Sí, la seguridad de tus datos es nuestra prioridad.<br>
                    Toda la información se almacena en servidores seguros y se transmite de forma encriptada.<br>
                    Nunca compartimos tu información personal ni empresarial con terceros sin tu autorización.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- FAQ 06 -->
              <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>¿Puedo usar la aplicación en varios dispositivos?</h3>
                <div class="faq-content">
                  <p>Sí, puedes acceder a tu cuenta desde distintos dispositivos (teléfono o tablet).<br>
                    Solo necesitas iniciar sesión con tus credenciales y la información se sincronizará automáticamente.
                  </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->






            </div>

          </div>

        </div>

      </div>

    </section><!-- /Faq 2 Section -->

    <!-- Subscribe Section -->
    <!-- Subscribe Section -->
    <section id="subscribe" class="subscribe section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 justify-content-between align-items-center">
          <div class="col-lg-6">
            <div class="cta-content" data-aos="fade-up" data-aos-delay="200">
              <h2>Escríbenos</h2>
              <p>Queremos ayudarte. Déjanos tu mensaje y nos pondremos en contacto contigo para resolver tus dudas sobre
                nuestra aplicación PagMe.</p>

              <!-- Formulario -->
              <form id="whatsappForm" class="cta-form" data-aos="fade-up" data-aos-delay="300">
                <div class="input-group mb-3">
                  <input type="text" id="mensaje" class="form-control" placeholder="Escribe tu mensaje..."
                    aria-label="Mensaje">
                  <button class="btn btn-primary" type="submit" id="button-subscribe">Enviar Mensaje</button>
                </div>
              </form>

            </div>
          </div>
          <div class="col-lg-4">
            <div class="cta-image" data-aos="zoom-out" data-aos-delay="200">
              <img src="assets/img/cta/cta-1.webp" alt="" class="img-fluid">
            </div>
          </div>
        </div>
      </div>
    </section>




    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contactos</h2>

      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Dirección</h3>
                  <p>Quito - Ecuador</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>WhatsApp</h3>
                  <p>+593 98 850 0896</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email</h3>
                  <p>freddycalderon1990@gmail.com</p>
                </div>
              </div><!-- End Info Item -->

              <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d398.445339826875!2d-78.506740!3d-0.208577!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMMKwMTInMzAuOSJTIDc4wrAzMCcyNC4zIlc!5e0!3m2!1ses!2sec!4v1726505000000!5m2!1ses!2sec"
                width="100%" height="270" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>

            </div>
          </div>

          <div class="col-lg-7">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up"
              data-aos-delay="200">
              <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($contactCsrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Nombre</label>
                  <input type="text" name="name" id="name-field" class="form-control" maxlength="100" required="">
                </div>

                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Email</label>
                  <input type="email" class="form-control" name="email" id="email-field" maxlength="254" required="">
                </div>

                <div class="col-md-12">
                  <label for="subject-field" class="pb-2">Asunto</label>
                  <input type="text" class="form-control" name="subject" id="subject-field" maxlength="150" required="">
                </div>

                <div class="col-md-12">
                  <label for="message-field" class="pb-2">Mensaje</label>
                  <textarea class="form-control" name="message" rows="10" id="message-field" maxlength="10000"
                    required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Tu mensaje ha sido enviado. </div>

                  <button type="submit">Enviar</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">


    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.php" class="d-flex align-items-center">
            <span class="sitename">UnderPro</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Ecuador</p>
            <p>Quito</p>
            <p class="mt-3"><strong>WhatsApp:</strong> <span>+593 98 850 0896</span></p>
            <p><strong>Email:</strong> <span>freddycalderon1990@gmail.com</span></p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 footer-links">
          <h4>Links</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Inicio</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Acerca de</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Servicios</a></li>

          </ul>
        </div>



        <div class="col-lg-4 col-md-12">
          <h4>Redes </h4>
          <p></p>
          <div class="social-links d-flex">
            <a href="https://www.youtube.com/@TuCanal" target="_blank">
              <i class="bi bi-youtube"></i>
            </a>
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href="https://www.facebook.com/profile.php?id=100083172296571"><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <footer class="credits">
        <p>© 2025 <strong>UnderPro - PagMe</strong>. Todos los derechos reservados.</p>
      </footer>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

  <script>
    function enviarWhatsApp(plan) {
      const phone = "593988500896"; // tu número en formato internacional
      const mensaje = `Hola, quiero obtener el ${plan} de PagMe - mi Código de empresa es....`;
      const url = `https://wa.me/${phone}?text=${encodeURIComponent(mensaje)}`;
      window.open(url, "_blank"); // abre WhatsApp en nueva pestaña
    }



    document.getElementById("whatsappForm").addEventListener("submit", function (e) {
      e.preventDefault(); // Evita que recargue la página

      let mensaje = document.getElementById("mensaje").value.trim();
      if (mensaje === "") {
        alert("Por favor escribe un mensaje antes de enviar.");
        return;
      }

      // Número de WhatsApp con código de país (Ecuador = +593)
      let numero = "593988500896";

      // Construimos el enlace de WhatsApp
      let url = "https://wa.me/" + numero + "?text=" + encodeURIComponent(mensaje);

      // Abrir WhatsApp en nueva pestaña
      window.open(url, "_blank");
    });
  </script>


</body>

</html>
