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
  <title>PagMe | Control de préstamos, cobros y pagos</title>
  <meta name="description"
    content="Registra préstamos, cobros y pagos desde una sola app. Organiza las cuentas de tu negocio con PagMe y descarga la aplicación para Android.">
  <link rel="canonical" href="https://underpropagme.xyz/">
  <meta property="og:locale" content="es_EC">
  <meta property="og:site_name" content="PagMe">
  <meta property="og:title" content="PagMe | Control de préstamos, cobros y pagos">
  <meta property="og:description"
    content="Registra préstamos, cobros y pagos desde una sola app. Organiza las cuentas de tu negocio con PagMe.">
  <meta property="og:image" content="https://underpropagme.xyz/assets/img/hero-img.png">
  <meta property="og:image:alt" content="Ilustración de PagMe para organizar préstamos y cobros">
  <meta property="og:url" content="https://underpropagme.xyz/">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="PagMe | Control de préstamos, cobros y pagos">
  <meta name="twitter:description"
    content="Registra préstamos, cobros y pagos desde una sola app. Conoce PagMe y descárgala para Android.">
  <meta name="twitter:image" content="https://underpropagme.xyz/assets/img/hero-img.png">
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "@id": "https://underpropagme.xyz/#pagme",
      "name": "PagMe",
      "url": "https://underpropagme.xyz/",
      "description": "Aplicación para registrar préstamos, cobros y pagos.",
      "applicationCategory": "BusinessApplication",
      "operatingSystem": "Android",
      "downloadUrl": "https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro",
      "publisher": {
        "@type": "Organization",
        "name": "UnderPro",
        "url": "https://underpropagme.xyz/"
      }
    }
  </script>

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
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

      <a href="index.php" class="logo d-flex align-items-center me-auto" aria-label="PagMe, inicio">
        <span class="sitename">PagMe</span>
      </a>

      <nav id="navmenu" class="navmenu" aria-label="Navegación principal">
        <ul>
          <li><a href="#hero" class="active">Inicio</a></li>
          <li><a href="#about">Conoce PagMe</a></li>
          <li><a href="#services">Funciones</a></li>
          <li><a href="#pricing">Planes</a></li>
          <li><a href="#faq-2">Preguntas</a></li>
          <li><a href="#contact">Contacto</a></li>
          <li><a href="politica-privacidad.html">Política de Privacidad</a></li>
        </ul>
        <button class="mobile-nav-toggle d-xl-none bi bi-list" type="button" aria-label="Abrir menú"
          aria-controls="navmenu" aria-expanded="false"></button>
      </nav>

      <a class="btn-getstarted" href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro"
        target="_blank" rel="noopener noreferrer">Descargar</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
            <h1>Controla préstamos, cobros y pagos con PagMe</h1>
            <p>Registra los movimientos de tu negocio desde una sola aplicación y mantén tus cuentas más organizadas.</p>
            <div class="d-flex">
              <a href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro"
                class="btn-get-started" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-google-play" aria-hidden="true"></i> Descargar PagMe
              </a>
              <a href="https://www.youtube.com/watch?v=IglmKH6_rB4&list=PLY9us4vySZqABcXNkXA4_iJHv9YVXPpg3&index=2"
                class="glightbox btn-watch-video d-flex align-items-center" aria-label="Ver video de PagMe">
                <i class="bi bi-play-circle" aria-hidden="true"></i><span>Ver cómo funciona</span>
              </a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
            <img src="assets/img/optimized/hero-pagme.webp" class="img-fluid animated"
              alt="Ilustración de PagMe para organizar préstamos y cobros" width="900" height="900"
              fetchpriority="high" decoding="async">
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->


    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
          <h2>¿Qué es PagMe?</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p>
              PagMe es una aplicación móvil para registrar préstamos, cobros y pagos de tu actividad personal o negocio.
              Su objetivo es ayudarte a tener esa información organizada y disponible desde un solo lugar.
            </p>
            <ul>
              <li><i class="bi bi-check2-circle"></i> <span>Registra préstamos y movimientos de pago.</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Consulta la información desde tu teléfono o tablet.</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>PagMe es una herramienta administrativa; no presta dinero ni
                  funciona como entidad financiera.</span></li>
            </ul>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <p>Empieza con el periodo de prueba disponible y conoce las herramientas de PagMe para llevar el registro de
              tus cuentas. Los detalles de los planes están disponibles más abajo.</p>
            <a href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro"
              class="read-more" target="_blank" rel="noopener noreferrer">
              <span>Descargar en Google Play</span><i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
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
              <h3><span></span><strong>¿Por qué elegir PagMe?</strong></h3>
              <p>
                Lleva el registro de tus operaciones con una aplicación pensada para que consultar préstamos y cobros
                sea más sencillo.
              </p>
            </div>

            <div class="faq-container px-xl-5" data-aos="fade-up" data-aos-delay="200">

              <div class="faq-item faq-active">

                <h3><span>01</span> Registros en un solo lugar</h3>
                <div class="faq-content">
                  <p>Registra préstamos, cobros y pagos en PagMe para consultar la información cuando la necesites.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3><span>02</span> Seguimiento de tus movimientos</h3>
                <div class="faq-content">
                  <p>Consulta los cobros y pagos registrados para tener una referencia clara de los movimientos de tu
                    actividad.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3><span>03</span> Ayuda cuando la necesites</h3>
                <div class="faq-content">
                  <p>Si tienes una consulta sobre tu cuenta, puedes escribir al equipo de PagMe por
                    <a href="https://wa.me/593988500896" target="_blank" rel="noopener noreferrer">WhatsApp</a>.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div>

          <div class="col-lg-5 order-1 order-lg-2 why-us-img">
            <img src="assets/img/optimized/why-pagme.webp" class="img-fluid"
              alt="Ilustración sobre organización y seguimiento de movimientos" width="900" height="900"
              loading="lazy" decoding="async" data-aos="zoom-in" data-aos-delay="100">
          </div>
        </div>

      </div>

    </section><!-- /Why Us Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">

          <div class="col-lg-6 d-flex align-items-center">
            <img src="assets/img/optimized/registro-pagme.webp" class="img-fluid"
              alt="Ilustración de una persona revisando información de su negocio" width="900" height="600"
              loading="lazy" decoding="async">
          </div>

          <div class="col-lg-6 pt-4 pt-lg-0 content">

            <h3>Una forma práctica de organizar tus cuentas</h3>
            <p class="fst-italic">
              PagMe reúne herramientas para llevar el control de préstamos y consultar los movimientos relacionados con
              tu actividad.
            </p>

            <ul class="pagme-benefits">
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Registra préstamos y pagos.</li>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Consulta tus movimientos y reportes.</li>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Accede desde un teléfono o una tablet.</li>
            </ul>
            <a class="btn-get-started"
              href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro"
              target="_blank" rel="noopener noreferrer">Conocer PagMe en Google Play</a>

          </div>
        </div>

      </div>

    </section><!-- /Skills Section -->

    <!-- Services Section -->
    <section id="services" class="services section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Funciones para organizar tus cuentas</h2>
        <p>Registra la información de préstamos, cobros y pagos de tu actividad desde PagMe.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-activity icon"></i></div>
              <h4>Registro de préstamos</h4>
              <p>Guarda la información de tus préstamos y consulta tus registros desde la aplicación.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-bounding-box-circles icon"></i></div>
              <h4>Control de cobros y pagos</h4>
              <p>Organiza los movimientos relacionados con tus cobros y pagos en un solo lugar.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-calendar4-week icon"></i></div>
              <h4>Consultas y reportes</h4>
              <p>Revisa la información y los reportes disponibles para dar seguimiento a tu actividad.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-broadcast icon"></i></div>
              <h4>Acceso desde tus dispositivos</h4>
              <p>Consulta tu cuenta desde un teléfono o tablet e inicia sesión con tus credenciales.</p>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->


    <!-- Work Process Section -->
    <section id="work-process" class="work-process section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Empieza a usar PagMe</h2>
        <p>Descarga la aplicación y comienza a organizar los registros de tu actividad.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/optimized/guia-pagme-1.webp" alt="" class="img-fluid" width="900" height="600"
                  loading="lazy" decoding="async">
              </div>
              <div class="steps-content">
                <div class="steps-number">01</div>
                <h3>Descarga la aplicación</h3>
                <p>Encuentra PagMe en Google Play e instálala en tu dispositivo Android.</p>
                <div class="steps-features">
                  <div class="feature-item">

                    <span>Abre la ficha oficial de PagMe en Google Play.</span>
                  </div>
                  <div class="feature-item">

                    <span>Revisa los detalles de la aplicación antes de instalarla.</span>
                  </div>
                  <div class="feature-item">

                    <span>Inicia PagMe desde tu teléfono una vez instalada.</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/optimized/guia-pagme-2.webp" alt="" class="img-fluid" width="900" height="600"
                  loading="lazy" decoding="async">
              </div>
              <div class="steps-content">
                <div class="steps-number">02</div>
                <h3>Accede a tu cuenta</h3>
                <p>Regístrate o inicia sesión con los datos de tu cuenta para acceder a tus registros.</p>
                <div class="steps-features">
                  <div class="feature-item">

                    <span>Usa tus credenciales de PagMe.</span>
                  </div>
                  <div class="feature-item">

                    <span>Si necesitas ayuda, contacta al equipo por WhatsApp.</span>
                  </div>
                  <div class="feature-item">

                    <span>El periodo de prueba y sus condiciones se describen en las preguntas frecuentes.</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/optimized/guia-pagme-3.webp" alt="" class="img-fluid" width="900" height="600"
                  loading="lazy" decoding="async">
              </div>
              <div class="steps-content">
                <div class="steps-number">03</div>
                <h3>Registra tus movimientos</h3>
                <p>Utiliza PagMe para registrar préstamos, cobros y pagos y consultar la información cuando lo necesites.</p>
                <div class="steps-features">
                  <div class="feature-item">

                    <span>Registra la información de tus préstamos.</span>
                  </div>
                  <div class="feature-item">

                    <span>Da seguimiento a los cobros y pagos registrados.</span>
                  </div>
                  <div class="feature-item">

                    <span>Consulta los reportes disponibles en la aplicación.</span>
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

      <img src="assets/img/bg/bg-8.webp" alt="" loading="lazy">

      <div class="container">

        <div class="row" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-9 text-center text-xl-start">
            <h3>Organiza tus préstamos y cobros con PagMe</h3>
            <p>Conoce la aplicación y revisa si sus herramientas se ajustan a las necesidades de tu actividad.</p>
          </div>
          <div class="col-xl-3 cta-btn-container text-center">
            <a class="cta-btn align-middle"
              href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro" target="_blank"
              rel="noopener noreferrer">
              Descargar PagMe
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
        <h2>Opiniones de usuarios</h2>
        <p>Experiencias compartidas por personas que han utilizado PagMe.</p>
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
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="" width="90" height="90" loading="lazy" decoding="async">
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
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="" width="90" height="90" loading="lazy" decoding="async">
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
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="" width="90" height="90" loading="lazy" decoding="async">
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
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="" width="90" height="90" loading="lazy" decoding="async">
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
                <img src="assets/img/person/usuario.png" class="testimonial-img" alt="" width="90" height="90" loading="lazy" decoding="async">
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
        <h2>Preguntas frecuentes</h2>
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
                  <p>Consulta la <a href="politica-privacidad.html">Política de Privacidad de PagMe</a> para conocer
                    cómo se trata la información. Evita compartir tus credenciales y contacta con el equipo si tienes
                    dudas sobre tu cuenta.</p>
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
              <form id="whatsappForm" class="cta-form" action="https://wa.me/593988500896" method="get"
                data-aos="fade-up" data-aos-delay="300">
                <div class="input-group mb-3">
                  <label for="mensaje" class="visually-hidden">Mensaje para el equipo de PagMe</label>
                  <input type="text" id="mensaje" name="text" class="form-control" placeholder="Escribe tu mensaje..."
                    aria-label="Mensaje para el equipo de PagMe" maxlength="500" required>
                  <button class="btn btn-primary" type="submit" id="button-subscribe">Enviar Mensaje</button>
                </div>
              </form>

            </div>
          </div>
          <div class="col-lg-4">
            <div class="cta-image" data-aos="zoom-out" data-aos-delay="200">
              <img src="assets/img/cta/cta-1.webp" alt="" class="img-fluid" loading="lazy">
            </div>
          </div>
        </div>
      </div>
    </section>




    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contacto</h2>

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
                  <p><a href="https://wa.me/593988500896" target="_blank"
                      rel="noopener noreferrer">+593 98 850 0896</a></p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email</h3>
                  <p><a href="mailto:freddycalderon1990@gmail.com">freddycalderon1990@gmail.com</a></p>
                </div>
              </div><!-- End Info Item -->

              <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d398.445339826875!2d-78.506740!3d-0.208577!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMMKwMTInMzAuOSJTIDc4wrAzMCcyNC4zIlc!5e0!3m2!1ses!2sec!4v1726505000000!5m2!1ses!2sec"
                width="100%" height="270" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" title="Mapa de ubicación de PagMe en Quito, Ecuador">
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

                  <button type="submit">Enviar mensaje</button>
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
          <a href="index.php" class="d-flex align-items-center" aria-label="PagMe, inicio">
            <span class="sitename">PagMe</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Una aplicación de UnderPro</p>
            <p>Ecuador</p>
            <p>Quito</p>
            <p class="mt-3"><strong>WhatsApp:</strong> <a href="https://wa.me/593988500896" target="_blank"
                rel="noopener noreferrer">+593 98 850 0896</a></p>
            <p><strong>Email:</strong> <a href="mailto:freddycalderon1990@gmail.com">freddycalderon1990@gmail.com</a></p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 footer-links">
          <h4>Explora PagMe</h4>
          <ul>
            <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <a href="#hero">Inicio</a></li>
            <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <a href="#about">Conoce PagMe</a></li>
            <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <a href="#services">Funciones</a></li>
            <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <a href="#pricing">Planes</a></li>
            <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <a href="politica-privacidad.html">Privacidad</a></li>
          </ul>
        </div>



        <div class="col-lg-4 col-md-12">
          <h4>Sigue a PagMe</h4>
          <p>Visita nuestras redes y conoce más sobre la aplicación.</p>
          <div class="social-links d-flex">
            <a href="https://www.facebook.com/profile.php?id=100083172296571" target="_blank"
              rel="noopener noreferrer" aria-label="PagMe en Facebook">
              <i class="bi bi-facebook" aria-hidden="true"></i>
            </a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <footer class="credits">
        <p>© <?= date('Y') ?> <strong>PagMe · UnderPro</strong>. Todos los derechos reservados.</p>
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
  <a href="#header" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"
    aria-label="Volver arriba"><i class="bi bi-arrow-up-short" aria-hidden="true"></i></a>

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




</body>

</html>
