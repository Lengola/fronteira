@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Lista de Notícias</h1>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <strong>Sucesso!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <strong>Erro!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <section class="section">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Notícias Publicadas</h5>

        <a href="{{ route('noticias.create') }}" class="btn btn-primary mb-3">
          <i class="bi bi-plus-circle"></i> Nova Notícia
        </a>

        <div class="table-responsive">
          <table class="table table-striped datatable">
            <thead>
              <tr>
                <th>#</th>
                <th>Título</th>
                <th>Resumo</th>
                <th>Autor</th>
                <th>Publicado</th>
                <th>Posto</th>
                <th>Utilizador</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($noticias as $noticia)
              <tr>
                <td>{{ $noticia->id }}</td>
                <td>{{ Str::limit($noticia->titulo, 30) }}</td>
                <td>{{ Str::limit($noticia->resumo, 50) }}</td>
                <td>{{ $noticia->autor ?? '-' }}</td>
                <td>
                  @if($noticia->publicado)
                    <span class="badge bg-success">Sim</span>
                  @else
                    <span class="badge bg-secondary">Não</span>
                  @endif
                </td>
                <td>{{ $noticia->posto->nome ?? '-' }}</td>
                <td>{{ $noticia->user->email ?? '-' }}</td>
                <td class="d-flex">
                  {{-- Botão de Publicar/Despublicar --}}
                  <form action="{{ route('noticias.toggle', $noticia->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm {{ $noticia->publicado ? 'btn-danger' : 'btn-success' }}" title="{{ $noticia->publicado ? 'Despublicar' : 'Publicar' }}">
                      <i class="bi {{ $noticia->publicado ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                    </button>
                  </form>

                  <a href="{{ route('noticias.edit', $noticia->id) }}" class="btn btn-sm btn-warning ms-1">
                    <i class="bi bi-pencil-square"></i>
                  </a>

                  <form action="{{ route('noticias.destroy', $noticia->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Deseja realmente excluir esta notícia?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger ms-1">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </section>
</main> 
@endsection
