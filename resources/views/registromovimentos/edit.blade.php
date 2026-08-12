@extends('layouts.admin')

@section('content')
<main id="main" class="main">
        <div class="container">
            <h3 class="mb-4">Editar Registro de Movimento</h3>
        </div>
<section class="section">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body pt-4">



            @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif



            @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


            <form class="row g-3 needs-validation"
                id="multiStepForm"
                novalidate
                method="POST"
                action="{{ route('registro_movimentos.update', $registro->id) }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Foto -->
                <div class="col-md-4">
                <div class="foto mb-2">
                    <img src="{{ $registro->pessoa->foto
                                ? asset('storage/' . $registro->pessoa->foto)
                                : asset('assets/img/Camera.JPG') }}"
                        width="100px"
                        id="imagem-preview"
                        class="img-thumbnail"
                        alt="Imagem Preview">
                </div>
                <div class="form-floating">
                    <input type="file" class="form-control mark" name="image" id="imagem" onchange="previewImagem()">
                    <label for="imagem">Alterar Foto</label>
                </div>
                </div>

                {{-- Etapa 1 - Dados Pessoais --}}
                <div id="step1" class="row">
                <h5 class="mt-3">Dados Pessoais</h5>
                <div class="col-md-6">
                    <label class="form-label">Nome</label>
                    <input type="text" class="form-control" name="nome"
                        value="{{ old('nome',$registro->pessoa->nome ?? '') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Nacionalidade</label>
                    <input type="text" class="form-control" name="nacionalidade"
                        value="{{ old('nacionalidade',$registro->pessoa->nacionalidade ?? '') }}" required>
                </div>

                <!-- Documento -->
                @php
                    $documentType = old('document_type', $registro->pessoa->tipo_doc ?? 'bi');
                @endphp
                <div class="col-md-2">
                    <label class="form-label">Documento</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="document_type" value="bi"
                            {{ strcasecmp($documentType, 'bi') === 0 ? 'checked' : '' }}>
                        <label class="form-check-label">BI</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label d-block">&nbsp;</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="document_type" value="passaporte"
                            {{ strcasecmp($documentType, 'passaporte') === 0 ? 'checked' : '' }}>
                        <label class="form-check-label">Passaporte</label>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nº do Documento</label>
                    <input type="text" class="form-control" name="n_doc"
                        value="{{ old('n_doc',$registro->pessoa->n_doc ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Profissão</label>
                    <input type="text" class="form-control" name="profissao"
                        value="{{ old('profissao',$registro->pessoa->profissao ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Gênero</label>
                    <select class="form-select" name="genero" required>
                    <option value="">Escolha...</option>
                    <option value="Masculino" {{ old('sexo', $registro->pessoa->sexo ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Feminino" {{ old('sexo', $registro->pessoa->sexo ?? '') == 'Feminino' ? 'selected' : '' }}>Feminino</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Movimento</label>
                    <select class="form-select" name="movimento" required>
                    <option value="">Selecione...</option>
                    <option value="Entrada" {{ $registro->movimento == 'Entrada' ? 'selected' : '' }}>Entrada</option>
                    <option value="Saída" {{ $registro->movimento == 'Saída' ? 'selected' : '' }}>Saída</option>
                    <option value="Estadia" {{ $registro->movimento == 'Estadia' ? 'selected' : '' }}>Estadia</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Situação</label>
                    <select class="form-select" name="situacao" required>
                    <option value="">Selecione...</option>
                    <option value="Legal" {{ $registro->situacao == 'Legal' ? 'selected' : '' }}>Legal</option>
                    <option value="Ilegal" {{ $registro->situacao == 'Ilegal' ? 'selected' : '' }}>Ilegal</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Data</label>
                    <input type="date" class="form-control" name="data"
                        value="{{ old('data',$registro->data ? \Carbon\Carbon::parse($registro->data)->format('Y-m-d') : '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Idade</label>
                    <input type="number" class="form-control" name="idade"
                        value="{{ old('idade',$registro->idade ?? '') }}" required min="0">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Local de Entrada</label>
                    <input type="text" class="form-control" name="local_entrada"
                        value="{{ old('local_entrada',$registro->local_entrada ?? '') }}" required>
                </div>

                <div class="text-end mt-4">
                    <button type="button" class="btn btn-primary" onclick="proximaEtapa()">Próximo</button>
                </div>
                </div>

                {{-- Etapa 2 - Dados Complementares --}}
                <div id="step2" class="row" style="display: none;">
                <h5 class="mt-3">Dados Complementares</h5>

                <div class="col-md-6">
                    <label class="form-label">Proveniência</label>
                    <input type="text" class="form-control" name="proveniencia"
                        value="{{ old('proveniencia',$registro->proveniencia ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Instituição</label>
                    <input type="text" class="form-control" name="instituicao"
                        value="{{ old('instituicao',$registro->instituicao ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Meio de Transporte</label>
                    <input type="text" class="form-control" name="meio_transporte"
                        value="{{ old('meio_transporte',$registro->meio_transporte ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Descrição do Meio</label>
                    <input type="text" class="form-control" name="descricao_do_meio"
                        value="{{ old('descricao_do_meio',$registro->descricao_do_meio ?? '') }}">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Outras Informações</label>
                    <textarea class="form-control" name="outras_informacao" rows="3">{{ old('outras_informacao',$registro->outras_informacao ?? '') }}</textarea>
                </div>

                <div class="text-end mt-4">
                    <button type="button" class="btn btn-secondary" onclick="etapaAnterior()">Anterior</button>
                    <button type="submit" class="btn btn-success">Atualizar</button>
                </div>
                </div>
            </form>
        </div>
      </div>
    </div>
</section>



</main>

{{-- Scripts --}}
<script>
    function proximaEtapa() {
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'flex';
    }

    function etapaAnterior() {
        document.getElementById('step2').style.display = 'none';
        document.getElementById('step1').style.display = 'flex';
    }

    function previewImagem() {
        const input = document.getElementById('imagem');
        const preview = document.getElementById('imagem-preview');
        const file = input.files[0];
        const reader = new FileReader();

        reader.onloadend = function () {
            preview.src = reader.result;
        };

        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
