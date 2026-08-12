@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Editar Notícia</h1>
  </div>

  <section class="section">
    <div class="card shadow-sm border-0" data-aos="fade-up">
      <div class="card-body">
        <h5 class="card-title text-primary">Atualizar notícia</h5>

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

        <form action="{{ route('noticias.update', $noticia->id) }}" method="POST" enctype="multipart/form-data" class="row g-3 mt-3">
          @csrf
          @method('PUT')

          <div class="col-md-12">
            <label for="titulo" class="form-label">📰 Título da Notícia</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $noticia->titulo) }}" required>
          </div>

          <div class="col-md-12">
            <label for="resumo" class="form-label">📌 Resumo</label>
            <textarea name="resumo" rows="3" class="form-control" required>{{ old('resumo', $noticia->resumo) }}</textarea>
          </div>

          <div class="col-md-12">
            <label for="conteudo" class="form-label">✍️ Conteúdo</label>
            <textarea name="conteudo" rows="6" class="form-control" required>{{ old('conteudo', $noticia->conteudo) }}</textarea>
          </div>

          <div class="col-md-12">
            <label for="imagem" class="form-label">🖼️ Nova Imagem (opcional)</label>
            <input type="file" name="imagem" class="form-control">
            @if ($noticia->imagem)
              <div class="mt-2">
                <strong>Imagem atual:</strong><br>
                <img src="{{ asset('storage/' . $noticia->imagem) }}" alt="Imagem atual" class="img-thumbnail" width="150">
              </div>
            @endif
          </div>

          <div class="col-md-12 text-end mt-4">
            <a href="{{ route('noticias.index') }}" class="btn btn-secondary me-2">
              <i class="bi bi-arrow-left-circle"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-success">
              <i class="bi bi-save"></i> Atualizar Notícia
            </button>
          </div>
        </form>

      </div>
    </div>
  </section>
</main>
@endsection
