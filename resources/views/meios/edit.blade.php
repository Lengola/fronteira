@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>{{ isset($meio) ? 'Editar Meio' : 'Cadastrar Novo Meio' }}</h2>

    <form action="{{ isset($meio) ? route('meios.update', $meio->id) : route('meios.store') }}" method="POST">
        @csrf
        @if(isset($meio))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="tipo">Tipo</label>
            <select name="tipo" class="form-control" required>
                <option value="">Selecione</option>
                @foreach(['Viatura','Arma','Comunicação','Informática','Outro'] as $tipo)
                    <option value="{{ $tipo }}" {{ (isset($meio) && $meio->tipo == $tipo) ? 'selected' : '' }}>{{ $tipo }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nome</label>
            <input type="text" name="nome" class="form-control" value="{{ $meio->nome ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Número de Série</label>
            <input type="text" name="numero_serie" class="form-control" value="{{ $meio->numero_serie ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Descrição</label>
            <textarea name="descricao" class="form-control">{{ $meio->descricao ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <input type="text" name="estado" class="form-control" value="{{ $meio->estado ?? 'Operacional' }}">
        </div>

        <div class="mb-3">
            <label>Data de Aquisição</label>
            <input type="date" name="data_aquisicao" class="form-control" value="{{ $meio->data_aquisicao ?? '' }}">
        </div>

      

        <div class="mb-3">
            <label>Responsável</label>
            <input type="text" name="responsavel" class="form-control" value="{{ $meio->responsavel ?? '' }}">
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('meios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
