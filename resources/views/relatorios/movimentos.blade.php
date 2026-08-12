@extends('layouts.admin')

@section('content') 
<style>
  body, .main {
    background-color: #1e1e2f;
    font-family: 'Segoe UI', sans-serif;
    color: #e0e0e0;
  }

  .card-custom {
    background: linear-gradient(145deg, #2a2a3d, #1a1a2b);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.5);
  }

  .form-label {
    color: #ccc;
    font-size: 0.9rem;
  }

  .table thead {
    background-color: #343a40;
    color: #fff;
  }

  .table-striped tbody tr:nth-of-type(odd) {
    background-color: #dadae0ff;
  }

  .table-striped tbody tr:nth-of-type(even) {
    background-color: #fdfdffff;
  }
</style>

<main id="main" class="main">
<div class="container-fluid py-3">

  <!-- Cabeçalho -->
 <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">📊 Analise de dados - {{-- $ano --}}</h6>
                </div>
</div>

  <!-- Filtro de datas -->
  <form method="GET" action="{{ route('relatorios.movimentos') }}" class="row g-3 mb-4">
    <div class="col-md-4">
      <label class="form-label">Data Início</label>
      <input type="date" name="data_inicio" value="{{ request('data_inicio') }}" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Data Fim</label>
      <input type="date" name="data_fim" value="{{ request('data_fim') }}" class="form-control" required>
    </div>
    <div class="col-md-4 d-flex align-items-end">
      <button type="submit" class="btn btn-outline-light">
        <i class="bi bi-search"></i> Consultar
      </button>
    </div>
  </form>

  <div class="mb-3">
            <a href="{{ route('relatorios.movimentospdf_p', ['data_inicio' => request('data_inicio'), 'data_fim' => request('data_fim') ]) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
            </a>
        </div>

  @if(!request('data_inicio') || !request('data_fim'))
    <div class="alert alert-warning">
      🚨 Por favor, selecione as <strong>datas de início e fim</strong> para visualizar os resultados.
    </div>
  @elseif($movimentos->isEmpty())
    <div class="alert alert-info">
      📅 Nenhum movimento encontrado no período selecionado.
    </div>
  @else
  <!-- Resultado -->
  <div class="card card-custom">
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Data</th>
            <th>Movimento</th>
            <th>Posto</th>
            <th>Meio de Transporte</th>
            <th>Acompanhado</th>
          </tr>
        </thead>
        <tbody>
          @foreach($movimentos as $index => $mov)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $mov->pessoa->nome ?? 'N/A' }}</td>
            <td>{{ \Carbon\Carbon::parse($mov->data)->format('d/m/Y') }}</td>
            <td>{{ $mov->movimento }}</td>
            <td>{{ $mov->posto }}</td>
            <td>{{ $mov->meio_transporte }}</td>
            <td>
              <span class="badge {{ $mov->acompanhado ? 'bg-success' : 'bg-secondary' }}">
                {{ $mov->acompanhado ? 'Sim' : 'Não' }}
              </span>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endif

</div>
</main>
@endsection
