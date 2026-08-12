@extends('layouts.inicio')

 <link href="{{ asset('inicio/assets/img/icon/pgf.png')}}" rel="icon">
  <main id="main">
   @section('content')

<!-- ======= Header(Menu) ======= -->
  @include('layouts.inicio_menu')
<!-- ======= Ende Header(Menu) ======= -->

   <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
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
  </section><!-- End Hero -->



    <!-- ======= Noticia ======= -->
    <section id="noticia" class="events">

      @include('noticias.index')

    </section><!-- Noticia -->





   <!-- ======= about Section ======= -->
    <section id="about" class="specials">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Sobre nós</h2>
          <p>Conheça Nossas Atividades</p>
        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-3">
            <ul class="nav nav-tabs flex-column">
              <li class="nav-item">
                <a class="nav-link active show" data-bs-toggle="tab" href="#tab-1">Missão</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-2">Vissão</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-3">Valores</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-9 mt-4 mt-lg-0">
            <div class="tab-content">
              <div class="tab-pane active show" id="tab-1">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Missão</h3>
                    <!--p class="fst-italic">Qui laudantium consequatur laborum sit qui ad sapiente dila parde sonata raqer a videna mareta paulona marka</p-->
                    <p>
                      Preservar a Soberania Nacional, garantir a Vigilância e protecção da Fronteira Estatal, participar na manutenção da Ordem Pública e protecção da Flora e Fauna na zona Fronteiriça.
                    </p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="{{ asset('inicio/assets/img/sobre/sb1.jpg')}}" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-2">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Visão</h3>
                    <p>
                      Ser um Órgão de referência Nacional e Regional, investindo na formação de quadros e no desenvolvimento das Tecnologias de Vigilância.
                    </p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="{{ asset('inicio/assets/img/sobre/sb2.jpg')}}" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-3">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Valores</h3>
                    <p>
                       Patriotismo | Disciplina | Comprometimento | Espírito de Missão.
                    </p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="{{ asset('inicio/assets/img/sobre/sb3.jpg')}}" alt="" class="img-fluid" width="1140" height="763">

                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </section><!-- End Specials Section -->

    <!-- ======= Events Section ======= -->
    <section id="events" class="events">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Eventos</h2>
          <p>Eventos</p>
        </div>

        <div class="events-slider swiper-container" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="row event-item">
                <div class="col-lg-6">
                  <img src="{{ asset('inicio/assets/img/envento/env1.jpg')}}" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>A Polícia de Guarda Fronteira foi exortada</h3>
                  <div class="price">
                    <p><span>2024</span></p>
                  </div>
                    Caxito - A Polícia de Guarda Fronteira foi exortada, sexta-feira, a adoptar medidas específicas e especiais para a garantia da segurança e integridade territorial do país.                  <p>
                    Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                    velit esse cillum dolore eu fugiat nulla pariatur
                  </p>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="row event-item">
                <div class="col-lg-6">
                  <img src="{{ asset('inicio/assets/img/envento/env2.jpg')}}" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Private Parties</h3>
                  <div class="price">
                    <p><span></span></p>
                  </div>
                  escrever aqui
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="row event-item">
                <div class="col-lg-6">
                  <img src="{{ asset('inicio/assets/img/envento/env3.jpg')}}" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Reunião</h3>
                  <div class="price">
                    <p><span></span></p>
                  </div>
                  Os Membros da Unidade Técnica Central do Comité de Gestão Coordenada de Fronteiras (CGCF) reuniram na passada sexta-feira, 13 de Janeiro, no Comando Nacional da Polícia de Guarda Fronteiras de Angola (PGFA), sito no município de Cacuaco, província de Luanda.


                </div>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </section><!-- End Events Section -->



    <!-- ======= Testimonials Section ======= ->
    <section id="testimonials" class="testimonials section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Testimonials</h2>
          <p>What they're saying about us</p>
        </div>

        <div class="testimonials-slider swiper-container" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam, risus at semper.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('inicio/assets/img/testimonials/testimonials-1.jpg')}}" class="testimonial-img" alt="">
                <h3>Saul Goodman</h3>
                <h4>Ceo &amp; Founder</h4>
              </div>
            </div><!-- End testimonial item ->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('inicio/assets/img/testimonials/testimonials-2.jpg')}}" class="testimonial-img" alt="">
                <h3>Sara Wilsson</h3>
                <h4>Designer</h4>
              </div>
            </div><!-- End testimonial item ->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('inicio/assets/img/testimonials/testimonials-3.jpg')}}" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Store Owner</h4>
              </div>
            </div><!-- End testimonial item ->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('inicio/assets/img/testimonials/testimonials-4.jpg')}}" class="testimonial-img" alt="">
                <h3>Matt Brandon</h3>
                <h4>Freelancer</h4>
              </div>
            </div><!-- End testimonial item ->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
                <img src="{{ asset('inicio/assets/img/testimonials/testimonials-5.jpg')}}" class="testimonial-img" alt="">
                <h3>John Larson</h3>
                <h4>Entrepreneur</h4>
              </div>
            </div><!-- End testimonial item ->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </section><!-- End Testimonials Section -->

    <!-- ======= Gallery Section ======= -->
<section id="gallery" class="gallery py-5">
  <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Galeria</h2>
          <p>Galeria</p>
        </div>
      </div>

  <div class="container-fluid px-4" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-3" id="galleryContainer">
      @for ($i = 1; $i <= 10; $i++)
        <div class="col-lg-3 col-md-4 gallery-item" data-img="{{ $i }}">
          <div class="shadow rounded-3 overflow-hidden border">
            <a href="{{ asset("inicio/assets/img/galeria/{$i}.jpg") }}" class="gallery-lightbox" data-gall="gallery-item">
              <img src="{{ asset("inicio/assets/img/galeria/{$i}.jpg") }}" alt="Imagem {{ $i }}" class="img-fluid w-100 h-100 object-fit-cover" style="height: 200px;">
            </a>
          </div>
        </div>
      @endfor
    </div>

    <div class="text-center mt-4">
      <button id="loadMoreBtn" class="btn btn-outline-primary px-4 py-2 rounded-pill">Carregar mais</button>
    </div>
  </div>
</section>
<!-- End Gallery Section -->

<!-- JavaScript para carregar mais imagens -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const totalImages = 26;
    const batchSize = 10;
    let currentCount = 10;

    const galleryContainer = document.getElementById("galleryContainer");
    const loadMoreBtn = document.getElementById("loadMoreBtn");

    loadMoreBtn.addEventListener("click", function () {
      const fragment = document.createDocumentFragment();

      for (let i = currentCount + 1; i <= Math.min(currentCount + batchSize, totalImages); i++) {
        const col = document.createElement("div");
        col.className = "col-lg-3 col-md-4 gallery-item";
        col.setAttribute("data-img", i);
        col.innerHTML = `
          <div class="shadow rounded-3 overflow-hidden border">
            <a href="/inicio/assets/img/galeria/${i}.jpg" class="gallery-lightbox" data-gall="gallery-item">
              <img src="/inicio/assets/img/galeria/${i}.jpg" alt="Imagem ${i}" class="img-fluid w-100 h-100 object-fit-cover" style="height: 200px;">
            </a>
          </div>
        `;
        fragment.appendChild(col);
      }

      galleryContainer.appendChild(fragment);
      currentCount += batchSize;

      if (currentCount >= totalImages) {
        loadMoreBtn.style.display = "none";
      }
    });
  });
</script>

{{--end tudo sobregaleria --}}

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Contactos</h2>
          <p>Contacte-nos</p>
        </div>
      </div>

     <!--div data-aos="fade-up">
  <iframe
    width="100%"
    height="350"
    frameborder="0"
    style="border:0"
    src="https://www.google.com/maps?q=-9.24191,13.73549&hl=pt-PT&z=15&output=embed"
    allowfullscreen>
  </iframe>
</div-->



      </div>

      <div class="container" data-aos="fade-up">

        <div class="row mt-5">

          <!-- Modern Contact Info Section -->
<div class="container py-5">
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 text-center">

    <div class="col">
      <div class="card border-0 shadow-sm h-100 p-4">
        <i class="bi bi-geo-alt-fill fs-2 text-primary mb-3"></i>
        <h5 class="fw-bold">Localização</h5>
        <p class="text-muted mb-0">Município, rua,<br> Província, Angola</p>
      </div>
    </div>

    <div class="col">
      <div class="card border-0 shadow-sm h-100 p-4">
        <i class="bi bi-clock-fill fs-2 text-success mb-3"></i>
        <h5 class="fw-bold">Horário</h5>
        <p class="text-muted mb-0">Segunda-Sábado:<br> 08:00 - 23:00</p>
      </div>
    </div>

    <div class="col">
      <div class="card border-0 shadow-sm h-100 p-4">
        <i class="bi bi-envelope-fill fs-2 text-danger mb-3"></i>
        <h5 class="fw-bold">Email</h5>
        <p class="text-muted mb-0">lengola@example.com</p>
      </div>
    </div>

    <div class="col">
      <div class="card border-0 shadow-sm h-100 p-4">
        <i class="bi bi-telephone-fill fs-2 text-warning mb-3"></i>
        <h5 class="fw-bold">Contacto</h5>
        <p class="text-muted mb-0">+244 947 404 875</p>
      </div>
    </div>

  </div>
</div>



        </div>

      </div>
    </section><!-- End Contact Section -->

    @include("layouts.inicio_rodape")

  </main><!-- End #main -->
@endsection
