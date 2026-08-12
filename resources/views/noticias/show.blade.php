@extends('layouts.inicio')

{{-- Estilos personalizados --}}
<style>
  img.img-fluid {
    transition: transform 0.3s ease-in-out;
  }

  img.img-fluid:hover {
    transform: scale(1.03);
  }

  .resumo-box {
    background-color: #f8f9fa;
    border-left: 5px solid #0d6efd;
    padding: 1rem;
    border-radius: 0.75rem;
    margin-bottom: 1.5rem;
  }

  .resumo-box strong {
    color: #495057;
  }

  .resumo-text {
    color: #5a5a5a; /* Cinza escuro adaptável */
    font-size: 0.95rem;
  }

  @media (max-width: 768px) {
    .resumo-text {
      font-size: 1rem;
    }
    .img-fluid {
      max-height: none !important;
    }
  }

  .espaco1{
    padding-bottom: 100px;
  }
</style>

@section('content')
<main id="main" class="main ">
  <div class="espaco1"></div>
  <section class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <article class="bg-white p-4 p-md-5 shadow rounded-4" data-aos="fade-up">

          {{-- Cabeçalho --}}
          <header class="mb-4 border-bottom pb-3">
            <h1 class="fw-bold text-dark display-6">{{ $noticia->titulo }}</h1>
            <p class="text-muted small mt-2">
              🖋️ <strong>{{ $noticia->autor ?? 'Admin' }}</strong> |
              📅 {{ $noticia->created_at->format('d/m/Y') }}
            </p>
          </header>

          {{-- Resumo --}}
          @if($noticia->resumo)
          <div class="resumo-box d-flex align-items-start">
            <i class="bi bi-info-circle-fill me-2 text-primary fs-5"></i>
            <div>
              <strong class="d-block">Resumo:</strong>
              <span class="resumo-text">{{ $noticia->resumo }}</span>
            </div>
          </div>
          @endif

          {{-- Layout imagem + conteúdo --}}
          <div class="row g-4 align-items-start">
            {{-- Imagem --}}
            <div class="col-md-5">
              @if($noticia->imagem)
              <figure class="mb-0">
                <img src="{{ asset('storage/'.$noticia->imagem) }}" alt="Imagem da Notícia"
                  class="img-fluid rounded-4 shadow-sm w-100"
                  data-aos="zoom-in"
                  style="object-fit: cover; width: 100%; max-height: 400px;">
                <figcaption class="text-muted text-center mt-2 small">Imagem ilustrativa</figcaption>
              </figure>
              @endif
            </div>

            {{-- Conteúdo --}}
            <div class="col-md-7">
              <section class="fs-6 lh-lg text-dark">
                {!! nl2br(e($noticia->conteudo)) !!}
              </section>
            </div>
          </div>

          {{-- Botão Voltar --}}
          <div class="mt-5 text-start">
            <a href="{{ route('inicio') }}" class="btn btn-outline-dark rounded-pill px-4 py-2">
              ← Ver todas as notícias
            </a>
          </div>

        </article>
      </div>
    </div>
  </section>
</main>
@endsection
