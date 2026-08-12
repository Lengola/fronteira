@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Nova Notícia</h1>
  </div>

  <section class="section">
    <div class="card shadow-sm border-0" data-aos="fade-up">
      <div class="card-body">
        <h5 class="card-title text-primary">Cadastrar nova notícia</h5>

        @if ($errors->any())
          <div class="alert alert-danger">
            <strong>Erros encontrados:</strong>
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('noticias.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 mt-3">
          @csrf

          <div class="col-md-12">
            <label for="titulo" class="form-label">📰 Título da Notícia</label>
            <input type="text" name="titulo" class="form-control" placeholder="Digite o título..." required>
          </div>

          <div class="col-md-12">
            <label for="resumo" class="form-label">📌 Resumo</label>
            <textarea name="resumo" rows="3" class="form-control" placeholder="Pequeno resumo da notícia..." required></textarea>
          </div>

          <div class="col-md-12">
            <label for="conteudo" class="form-label">✍️ Conteúdo</label>
            <textarea name="conteudo" rows="6" class="form-control" placeholder="Escreva o conteúdo completo da notícia..." required></textarea>
          </div>

          <div class="col-md-12">
            <label for="imagem" class="form-label">🖼️ Imagem (opcional)</label>
            <input type="file" name="imagem" class="form-control">
          </div>

          <div class="col-md-12 text-end mt-4">
            <a href="{{ route('noticias.index') }}" class="btn btn-secondary me-2">
              <i class="bi bi-arrow-left-circle"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-upload"></i> Publicar Notícia
            </button>
          </div>
        </form>

      </div>
    </div>
  </section>
</main>
@endsection
