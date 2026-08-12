@extends('layouts.admin')



@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Lista de Usuários</h1>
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
        <h5 class="card-title">Usuários cadastrados</h5>

        <a href="{{ route('utilizadores.create') }}" class="btn btn-primary mb-3">
          <i class="bi bi-plus-circle"></i> Novo Usuário
        </a>

        <div class="table-responsive">
          <table class="table table-striped datatable">
            <thead>
              <tr>
                <th>#</th>
                <th>Nome</th>
                <th>BI</th>
                <th>Gênero</th>
                <th>Data Nasc.</th>
                <th>NIP</th>
                <th>Email</th>
                <th>Tipo</th>
                <th>Posto</th>
                <th>Estado</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($utilizadores as $utilizador)
              <tr>
                <td>{{ $utilizador->id }}</td>
                <td>
                  <a href="{{ route('utilizadores.edit', $utilizador->id) }}">
                    {{ $utilizador->pessoa->nome ?? '-' }}
                  </a>
                </td>
                <td>{{ $utilizador->pessoa->bi ?? '-' }}</td>
                <td>{{ $utilizador->pessoa->sexo ?? '-' }}</td>
                <td>{{ $utilizador->pessoa->data_nascimento ?? '-' }}</td>
                <td>{{ $utilizador->nip }}</td>
                <td>{{ $utilizador->email }}</td>
                <td>{{ $utilizador->role }}</td>
                <td>{{ $utilizador->posto->nome ?? '-' }}</td>
                <td>
                  <form action="{{ route('utilizador.toggleEstado', $utilizador->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm {{ $utilizador->estado === 'Ativo' ? 'btn-success' : 'btn-secondary' }}">
                      {{ $utilizador->estado }}
                    </button>
                  </form>
                </td>
                <td>
                  <a href="{{ route('utilizadores.edit', $utilizador->id) }}" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil-square"></i>
                  </a>

                  <form action="{{ route('utilizadores.destroy', $utilizador->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir este usuário?')">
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
