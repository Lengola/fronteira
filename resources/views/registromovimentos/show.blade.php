@extends('layouts.admin')

@section('content')
<main id="main" class="main">
    <div class="card bg-dark text-light shadow-lg border border-secondary">
        <div class="card-header bg-gradient-primary d-flex justify-content-between align-items-center">
            <h4 class="mb-0">🧾 Ficha Individual de Movimento</h4>
             
                                    <a href="{{ route('registro_movimentos.pdf',  $registro->id) }}" class="btn btn-danger">
                                        <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
                                    </a>
                       
        </div>

        <div class="card-body">
            <div class="row">
                {{-- Coluna da Imagem à Esquerda --}}
                <div class="col-md-3 text-center">
                    @if($registro->image && Storage::disk('public')->exists($registro->image))
                        <img src="{{ asset('storage/' . $registro->image) }}" alt="Imagem" class="img-fluid rounded shadow mb-2" style="max-height: 250px;">
                    @else
                        <img src="{{ asset('img/default_user.png') }}" alt="Sem imagem" class="img-fluid rounded shadow mb-2" style="max-height: 250px;">
                        <small class="text-muted d-block">Imagem não disponível</small>
                    @endif
                   

                       

                </div>

                {{-- Coluna com Informações --}}
                <div class="col-md-9">
                    <div class="row">
                        {{-- Informações Pessoais --}}
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-1">👤 Dados Pessoais</h5>
                            <p><strong>Nome:</strong> {{ $registro->pessoa->nome }}</p>
                            <p><strong>Tipo de Documento:</strong> {{ $registro->pessoa->tipo_doc }}</p>
                            <p><strong>Nº do Documento:</strong> {{ $registro->pessoa->n_doc }}</p>
                            <p><strong>Sexo:</strong> {{ $registro->pessoa->sexo }}</p>
                            <p><strong>Idade:</strong> {{ $registro->idade }}</p>
                            <p><strong>Profissão:</strong> {{ $registro->pessoa->profissao }}</p>
                            <p><strong>Nacionalidade:</strong> {{ $registro->pessoa->nacionalidade }}</p>
                        </div>

                        {{-- Morada --}}
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-1">📍 Morada</h5>
                            @if($registro->pessoa->morada)
                                <p><strong>País:</strong> {{ $registro->pessoa->morada->pais }}</p>
                                <p><strong>Província:</strong> {{ $registro->pessoa->morada->provincia }}</p>
                                <p><strong>Município:</strong> {{ $registro->pessoa->morada->municipio }}</p>
                                <p><strong>Bairro:</strong> {{ $registro->pessoa->morada->bairro }}</p>
                                <p><strong>Rua:</strong> {{ $registro->pessoa->morada->rua }}</p>
                            @else
                                <p class="text-muted">Morada não cadastrada.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Detalhes do Movimento --}}
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-1">🚶‍♂️ Movimento</h5>
                            <p><strong>Data:</strong> {{ $registro->data->format('d/m/Y') }}</p>
                            <p><strong>Movimento:</strong> {{ $registro->movimento }}</p>
                            <p><strong>Situação:</strong> {{ $registro->situacao }}</p>
                            <p><strong>Local de Entrada:</strong> {{ $registro->local_entrada }}</p>
                            <p><strong>Instituição:</strong> {{ $registro->instituicao }}</p>
                            <p><strong>Proveniência:</strong> {{ $registro->proveniencia }}</p>
                        </div>

                        <div class="col-md-6">
                            <h5 class="border-bottom pb-1">🚙 Transporte e Itens</h5>
                            <p><strong>Meio de Transporte:</strong> {{ $registro->meio_transporte }}</p>
                           
                           {{--  --}}
                            <h5>Mercadorias</h5>

@php
    $mercadorias = is_array($registro->mercadorias) 
        ? $registro->mercadorias 
        : json_decode($registro->mercadorias, true);
@endphp

@if(!empty($mercadorias))
    <div class="row">
        @foreach($mercadorias as $index => $m)
            <div class="col-md-6 mb-3">
                <div class="border rounded p-2 shadow-sm bg-light text-dark">
                    <h6 class="mb-2">📦 Mercadoria {{ $index + 1 }}</h6>
                    <p><strong>Tipo:</strong> {{ $m['tipo'] }}</p>
                    <p><strong>Quantidade:</strong> {{ $m['quantidade'] }}</p>
                    <p><strong>Avaliação:</strong> {{ number_format($m['avaliacao'], 2, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p class="text-muted">Sem mercadorias cadastradas.</p>
@endif

                            {{--  --}}
                           
                           
                            <p><strong>Acompanhado:</strong> {{ $registro->acompanhado ? 'Sim' : 'Não' }}</p>
                            <p><strong>Acompanhantes:</strong>

                                    {{------}}
                          <h5>Acompanhantes</h5>

@php
    $acompanhantes = is_array($registro->acompanhantes) ? $registro->acompanhantes : json_decode($registro->acompanhantes, true);
@endphp

@if(!empty($acompanhantes))
    <div class="row">
        @foreach($acompanhantes as $index => $a)
            <div class="col-md-6 mb-3">
                <div class="border rounded p-2 shadow-sm bg-light text-dark">
                    <h6 class="mb-2">👥 Acompanhante {{ $index + 1 }}</h6>
                    <p><strong>Tipo:</strong> {{ $a['crianca'] ? 'Criança' : 'Adulto' }}</p>
                    <p><strong>Quantidade:</strong> {{ $a['quantidade'] }}</p>
                    <p><strong>Idade:</strong> {{ $a['idade'] }}</p>
                    <p><strong>Familiar:</strong> {{ $a['familiar'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p class="text-muted">Sem acompanhantes cadastrados.</p>
@endif

                        {{-----}}

                            </p>
                            <p><strong>Outras Informações:</strong> {{ $registro->outras_informacao }}</p>


                            
                        </div>
                    </div>

                    {{-- Registrado por --}}
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-1">👮 Registrado por</h5>
                            <p><strong>Utilizador:</strong> {{  $registro->user->pessoa->nome ?? 'Desconhecido' }}| <strong>NIP:</strong> {{  $registro->user->nip ?? 'Desconhecido' }}</p>
                            <p><strong>Posto:</strong> {{ $registro->posto ?? 'Não informado' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
