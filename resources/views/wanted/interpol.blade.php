@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4 text-primary">🌍 INTERPOL – Red Notices</h1>



    <div class="d-flex justify-content-between mt-4">
    @if($page > 1)
        <a href="{{ route('wanted.interpol', ['page' => $page-1, 'q' => $name]) }}" class="btn btn-outline-secondary">⬅ Página Anterior</a>
    @endif

    <a href="{{ route('wanted.interpol', ['page' => $page+1, 'q' => $name]) }}" class="btn btn-primary">Próxima Página ➡</a>
</div>

<p class="text-center text-muted mt-3">
    Página {{ $page }} – Total: {{ $total }} procurados
</p>





    <form method="GET" class="mb-4">
        <input type="text" name="q" value="{{ $name }}" placeholder="Pesquisar por nome..." class="form-control">
    </form>

    <div class="row">
        @foreach($items as $notice)
        <div class="col-md-4">
            <div class="card mb-4 shadow-lg border-primary">
                <img src="{{ $notice['_links']['thumbnail']['href'] ?? 'https://via.placeholder.com/300' }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">{{ $notice['forename'] ?? '' }} {{ $notice['name'] ?? '' }}</h5>
                    <p><strong>Nacionalidade:</strong> {{ implode(', ', $notice['nationalities'] ?? []) }}</p>
                    <p><strong>Data Nascimento:</strong> {{ $notice['date_of_birth'] ?? 'N/A' }}</p>
                    <a href="{{ $notice['_links']['self']['href'] }}" target="_blank" class="btn btn-outline-primary btn-sm">Mais Detalhes</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center">
        <a href="{{ route('wanted.interpol', ['page' => $page+1, 'q' => $name]) }}" class="btn btn-primary">Próxima Página</a>
    </div>
</div>
@endsection
