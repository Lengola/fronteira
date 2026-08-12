<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Guarda-Fronteira</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('inicio/assets/img/icon/pgf.png')}}" rel="icon">
  <link href="{{ asset('inicio/assets/img/icon/pgf.png')}}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('inicio/assets/vendor/animate.css/animate.min.css')}}" rel="stylesheet">
  <link href="{{ asset('inicio/assets/vendor/aos/aos.css')}}" rel="stylesheet">
  <link href="{{ asset('inicio/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{ asset('inicio/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{ asset('inicio/assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
  <link href="{{ asset('inicio/assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
  <link href="{{ asset('inicio/assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('inicio/assets/css/style.css')}}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Restaurantly - v3.1.0
  * Template URL: https://bootstrapmade.com/restaurantly-restaurant-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

<style>

  /* imagem em miniatura */
  .logo-mini {
  width: 50px;   /* controla o tamanho */
  height: 50px;  /* idem */
  margin: 3px;
  border-radius: 45%; /* deixa circular */
  object-fit: cover;  /* mantém o centro da imagem */
  transition: all 0.3s ease;
}

/* Responsivo: reduz em telas pequenas */
@media (max-width: 768px) {
  .logo-mini {
    width: 40px;
    height: 40px;
  }
}

@media (max-width: 480px) {
  .logo-mini {
    width: 30px;
    height: 30px;
  }
}
/*--------------------------------*/
</style>
</head>

<body>

  <!-- ======= Top Bar ======= -->
  <div id="topbar" class="d-flex align-items-center fixed-top">
    <div class="container d-flex justify-content-center justify-content-md-between">

      <div class="contact-info d-flex align-items-center">
        <i class="bi bi-phone d-flex align-items-center"><span>+244 947 404 875</span></i>
        <i class="bi bi-clock d-flex align-items-center ms-4"><!--span> Mon-Sat: 11AM - 23PM</span--></i>
      </div>

      <div class="languages d-none d-md-flex align-items-center">
        <ul>
          <!--li>En</li>
          <li><a href="#">De</a></li-->
        </ul>
      </div>
    </div>
  </div>


  <!-- ======= Hero Section ======= -->
  {{--<section id="hero" class="d-flex align-items-center">
    <div class="container position-relative text-center text-lg-start" data-aos="zoom-in" data-aos-delay="100">
      <div class="row">
        <div class="col-lg-8">
          <h1>Bem-vindo à <span>Polícia de Guarda Fronteira</span></h1>
          <h2>Mais de 40 anos assegurando a integridade das nossas fronteiras</h2>


          <div class="btns">
            <!--a href="#menu" class="btn-menu animated fadeInUp scrollto">Our Menu</a>
            <a href="#book-a-table" class="btn-book animated fadeInUp scrollto">Book a Table</a-->
          </div>
        </div>
        <div class="col-lg-4 d-flex align-items-center justify-content-center position-relative" data-aos="zoom-in" data-aos-delay="200">
          <!--a href="https://www.youtube.com/watch?v=L3gxRLHR4PA" class="glightbox"></a-->
          <a href="{{ asset('inicio/assets/video/principal.mp4')}}" class="glightbox play-btn"></a>
          <a href="{{ asset('inicio/assets/video/v1.mp4')}}" class="glightbox"></a>
        </div>

      </div>
    </div>
  </section><!-- End Hero -->--}}

  {{--<main id="main">--}}
     @yield('content')

 {{-- </main><!-- End #main>--}}


  <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('inicio/assets/vendor/aos/aos.js')}}"></script>
  <script src="{{ asset('inicio/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{ asset('inicio/assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
  <script src="{{ asset('inicio/assets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
  <script src="{{ asset('inicio/assets/vendor/php-email-form/validate.js')}}"></script>
  <script src="{{ asset('inicio/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('inicio/assets/js/main.js')}}"></script>




  <script>
  AOS.init();
</script>

</body>

</html>
