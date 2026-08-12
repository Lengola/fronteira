@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Postos Fronteiriços</h1>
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
        <h5 class="card-title">Lista de Postos</h5>

        <a href="{{ route('postos.create') }}" class="btn btn-primary mb-3">
          <i class="bi bi-plus-circle"></i> Novo Posto
        </a>

        <div class="table-responsive">
          <table class="table table-striped datatable">
            <thead>
              <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Morada</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($postos as $posto)
              <tr>
                <td>{{ $posto->id }}</td>
                <td>{{ $posto->nome }}</td>
                <td>{{ $posto->tipo }}</td>
                <td>
                  <form action="{{ route('postos.toggleEstado', $posto->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm {{ $posto->estado === 'Ativo' ? 'btn-success' : 'btn-secondary' }}">
                      {{ $posto->estado }}
                    </button>
                  </form>
                </td>
                <td>{{ $posto->morada->municipio ?? '-' }}</td>
                <td>{{ $posto->latitude }}</td>
                <td>{{ $posto->longitude }}</td>
                <td>
                  <a href="{{ route('postos.show', $posto) }}" class="btn btn-info btn-sm">
                    <i class="bi bi-eye"></i>
                  </a>

                  <a href="{{ route('postos.edit', $posto) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i>
                  </a>

                  <form action="{{ route('postos.destroy', $posto) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir este posto?')">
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
