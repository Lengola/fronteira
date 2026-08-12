@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4 text-dark">🕵 CIA – Procurados (Simulação)</h1>

    <div class="row">
        @foreach($items as $person)
        <div class="col-md-4">
            <div class="card mb-4 shadow-lg border-dark">
                <img src="{{ $person['photo'] }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">{{ $person['name'] }}</h5>
                    <p><strong>Crime:</strong> {{ $person['crime'] }}</p>
                    <p><strong>Recompensa:</strong> {{ $person['reward'] ?? 'N/A' }}</p>
                    <p>{{ $person['details'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
