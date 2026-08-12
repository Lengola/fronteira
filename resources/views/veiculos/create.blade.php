@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Cadastrar Veículo</h1>
  </div>


  @if ($errors->any())
    <div class="alert alert-danger">
        <strong>⚠️ Existem erros de validação:</strong>
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{--------------------Destroi a sessão criada no cadastro do movimento ---------------------------------- --}}
    @php
    session()->forget([
        'registro.id_movimento',
        'registro.pessoa_id',
        'registro.nome'
    ]);
@endphp


{{-- -------------------------------------------------------- --}}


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
        <h5 class="card-title">Cadastrar Veículo</h5>

        <form action="{{ route('veiculos.store') }}" method="POST">
            @csrf

            {{-- ID DO MOVIMENTO (OCULTO) --}}
            <input type="hidden" name="registromovimentos_id"
                   value="{{ old('registromovimentos_id', request('id_movimento')) }}">

            <div class="col-md-2">
                <label>Código</label>
                <input type="text" class="form-control"
                    name="registromovimentos_id"
                    value="{{ request('id_movimento') }}"
                    @if(request('id_movimento')) readonly @endif>
            </div>


           <div class="col-md-3">
    <label>Nome Proprietário</label>
    <input type="text"
           class="form-control"
           value="{{ request('nome') ?? old('nome') }}"
           disabled>

    <!-- Campo oculto para enviar o ID do proprietário -->
    <input type="hidden"
           name="proprietario_id"
           value="{{ request('pessoa_id') ?? old('proprietario_id') }}">
</div>





            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Matrícula</label>
                    <input type="text" name="matricula" class="form-control"
                           value="{{ old('matricula') }}" required>
                </div>
                <div class="col-md-6">
                    <label>Tipo de Veículo</label>
                    <input type="text" name="tipo_veiculo" class="form-control"
                           value="{{ old('tipo_veiculo') }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Marca</label>
                    <input type="text" name="marca" class="form-control"
                           value="{{ old('marca') }}" required>
                </div>
                <div class="col-md-4">
                    <label>Modelo</label>
                    <input type="text" name="modelo" class="form-control"
                           value="{{ old('modelo') }}">
                </div>
                <div class="col-md-4">
                    <label>Cor</label>
                    <input type="text" name="cor" class="form-control"
                           value="{{ old('cor') }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>País de Origem</label>
                    <input type="text" name="pais_origem" class="form-control"
                           value="{{ old('pais_origem') }}" required>
                </div>
                <div class="col-md-4">
                    <label>Ano Fabrico</label>
                    <input type="number" name="ano_fabrico" class="form-control"
                           value="{{ old('ano_fabrico') }}">
                </div>
                <div class="col-md-4">
                    <label>Finalidade</label>
                    <select name="finalidade" class="form-select">
                        <option value="Passageiros" {{ old('finalidade') == 'Passageiros' ? 'selected' : '' }}>Passageiros</option>
                        <option value="Carga" {{ old('finalidade') == 'Carga' ? 'selected' : '' }}>Carga</option>
                        <option value="Misto" {{ old('finalidade') == 'Misto' ? 'selected' : '' }}>Misto</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Estado</label>
                <select name="estado" class="form-select">
                    <option value="Ativo" {{ old('estado') == 'Ativo' ? 'selected' : '' }}>Ativo</option>
                    <option value="Inativo" {{ old('estado') == 'Inativo' ? 'selected' : '' }}>Inativo</option>
                    <option value="Apreendido" {{ old('estado') == 'Apreendido' ? 'selected' : '' }}>Apreendido</option>
                </select>
            </div>


            <button class="btn btn-success"><i class="bi bi-save"></i> Salvar</button>
        </form>

      </div>
    </div>
  </section>
</main>
@endsection
