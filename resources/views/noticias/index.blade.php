



 <section class="container py-5">

    <div class="section-title">
          <h2>📰 Últimas Notícias</h2>
          <p>Notícias</p>
    </div>

    <div class="row g-4">
      @forelse($noticias as $noticia)
        <div class="col-lg-4 col-md-6 d-flex" data-aos="zoom-in" data-aos-delay="100">
          <div class="card shadow-sm border-0 rounded-4 w-100 h-100 hover-shadow transition">
            @if($noticia->imagem)
              <img src="{{ asset('storage/'.$noticia->imagem) }}" class="card-img-top img-fluid rounded-top" style="height: 180px; object-fit: cover;" alt="Notícia">
            @else
              <img src="{{ asset('assets/img/default-news.jpg') }}" class="card-img-top img-fluid rounded-top" style="height: 180px; object-fit: cover;" alt="Padrão">
            @endif

            <div class="card-body d-flex flex-column">
              <h5 class="card-title text-dark fw-semibold">{{ $noticia->titulo }}</h5>
              <p class="card-text text-muted small">{{ Str::limit($noticia->resumo, 90, '...') }}</p>
              <div class="mt-auto">
                 <a href="{{ route('noticias.show1', $noticia->id) }}" class="btn btn-sm btn-outline-primary w-100 rounded-pill">
                  <i class="bi bi-eye-fill"></i> Ler mais
                </a>



              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center" data-aos="fade-in">
          <p class="text-muted">❗ Nenhuma notícia encontrada.</p>
        </div>
      @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center" data-aos="fade-up">
      {{ $noticias->links('pagination::bootstrap-5') }}
    </div>
  </section>

