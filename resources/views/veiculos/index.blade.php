@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Cadastrar Veículo</h1>
  </div>

  {{-- ALERTAS DE SUCESSO/ERRO --}}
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
        <h5 class="card-title">Veículos</h5>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Matrícula</th>
                <th>Tipo</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Cor</th>
                <th>Proprietário</th>
                <th>Posto</th>
                <th>Estado</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($veiculos as $veiculo)
            <tr>
                <td>{{ $veiculo->id }}</td>
                <td>{{ $veiculo->matricula }}</td>
                <td>{{ $veiculo->tipo_veiculo }}</td>
                <td>{{ $veiculo->marca }}</td>
                <td>{{ $veiculo->modelo }}</td>
                <td>{{ $veiculo->cor }}</td>
                <td>{{ $veiculo->pessoa->nome ?? 'N/A' }}</td>
                <td>{{ $veiculo->posto->nome ?? 'N/A' }}</td>
                <td>
                    <span class="badge
                        @if($veiculo->estado == 'Ativo') bg-success
                        @elseif($veiculo->estado == 'Inativo') bg-secondary
                        @else bg-danger @endif">
                        {{ $veiculo->estado }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('veiculos.edit', $veiculo->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('veiculos.destroy', $veiculo->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Tem certeza que deseja excluir este veículo?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">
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
