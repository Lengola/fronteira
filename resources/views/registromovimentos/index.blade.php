@extends('layouts.admin')

@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Registros de Movimento</h1>
    </div>

    <section class="section">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('registro_movimentos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus"></i> Novo Registro
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nome</th>
                                <th>Nº de documento</th>
                                <th>Gênero</th>
                                <th>Idade</th>
                                <th>Movimento</th>
                                <th>Situação</th>
                                <th>Data</th>
                                <th>Posto</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($registros as $registro)
                                <tr>
                                    <td> {{ $registro->id }}</td>
                                    <td>
                                        <a href="{{ route('registro_movimentos.show', $registro->id) }}">
                                             {{ $registro->pessoa->nome ?? '-' }}
                                         </a>
                                    </td>
                                    <td>{{ $registro->pessoa->n_doc ?? '-' }}</td>
                                    <td>{{ $registro->pessoa->sexo ?? '-' }}</td>
                                    <td>{{ $registro->idade ?? '-' }}</td>
                                    <td>{{ $registro->movimento }}</td>
                                    <td>{{ $registro->situacao ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($registro->data)->format('d/m/Y') }}</td>
                                    <td>{{ $registro->posto ?? '-' }}</td>
                                    <td>

                                        @can('acessar-admin')
                                        {{-- Apenas os administradores podem editar e eliminar os usuarios --}}
                                        <a href="{{ route('registro_movimentos.edit', $registro->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>



                                        <form action="{{ route('registro_movimentos.destroy', $registro->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja eliminar este registro?')">
                                                <i class="bi bi-trash"></i>
                                          </button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                            @if($registros->isEmpty())
                                <tr>
                                    <td colspan="10" class="text-center text-muted">Nenhum registro encontrado.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
