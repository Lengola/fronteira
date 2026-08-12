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
        <h5 class="card-title">Alterar Veículo</h5>

    <form action="{{ route('veiculos.update', $veiculo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Matrícula</label>
                <input type="text" name="matricula" class="form-control" value="{{ $veiculo->matricula }}" required>
            </div>
            <div class="col-md-6">
                <label>Tipo de Veículo</label>
                <input type="text" name="tipo_veiculo" class="form-control" value="{{ $veiculo->tipo_veiculo }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Marca</label>
                <input type="text" name="marca" class="form-control" value="{{ $veiculo->marca }}" required>
            </div>
            <div class="col-md-4">
                <label>Modelo</label>
                <input type="text" name="modelo" class="form-control" value="{{ $veiculo->modelo }}">
            </div>
            <div class="col-md-4">
                <label>Cor</label>
                <input type="text" name="cor" class="form-control" value="{{ $veiculo->cor }}">
            </div>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-select">
                <option value="Ativo" @if($veiculo->estado == 'Ativo') selected @endif>Ativo</option>
                <option value="Inativo" @if($veiculo->estado == 'Inativo') selected @endif>Inativo</option>
                <option value="Apreendido" @if($veiculo->estado == 'Apreendido') selected @endif>Apreendido</option>
            </select>
        </div>

        <button class="btn btn-primary"><i class="bi bi-save"></i> Atualizar</button>
        <a href="{{ route('veiculos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</div>
    </div>
  </section>
</main>
@endsection
