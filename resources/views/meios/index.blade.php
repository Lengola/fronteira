@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Lista de Meios</h1>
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
        <h5 class="card-title">Meios Cadastrados</h5>

        <a href="{{ route('meios.create') }}" class="btn btn-primary mb-3">
          <i class="bi bi-plus-circle"></i> Novo Meio
        </a>

        <div class="table-responsive">
          <table class="table table-striped datatable">
            <thead>
              <tr>
                <th>#</th>
                <th>Tipo</th>
                <th>Nome</th>
                <th>Nº Série</th>
                <th>Estado</th>
                <th>Responsável</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              @foreach($meios as $meio)
              <tr>
                <td>{{ $meio->id }}</td>
                <td>{{ $meio->tipo }}</td>
                <td>{{ $meio->nome }}</td>
                <td>{{ $meio->numero_serie }}</td>
                <td>
                  @if($meio->estado == 'Operacional')
                    <span class="badge bg-success">Operacional</span>
                  @elseif($meio->estado == 'Inoperacional')
                    <span class="badge bg-danger">Inoperacional</span>
                  @else
                    <span class="badge bg-secondary">{{ $meio->estado }}</span>
                  @endif
                </td>
                <td>{{ $meio->responsavel ?? '-' }}</td>
                <td>
                  <a href="{{ route('meios.edit', $meio->id) }}" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil-square"></i>
                  </a>

                  <form action="{{ route('meios.destroy', $meio->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir este meio?')">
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
