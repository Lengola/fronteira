@extends('layouts.admin')

@section('content')
<main id="main" class="main">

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
        <h1 class="mb-4 text-danger">🚨 FBI – Mais Procurados</h1>


    <form method="GET" class="mb-4">
        <input type="text" name="q" value="{{ $name }}" placeholder="Pesquisar por nome..." class="form-control">
    </form>

    <div class="row">
        @foreach($items as $person)
        <div class="col-md-4">
            <div class="card mb-4 shadow-lg border-danger">
                <img src="{{ $person['images'][0]['thumb'] ?? 'https://via.placeholder.com/300' }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">{{ $person['title'] }}</h5>
                    <p><strong>Crimes:</strong> {{ $person['crime'] ?? 'N/A' }}</p>
                    <p><strong>Recompensa:</strong> {{ $person['reward_text'] ?? 'Sem recompensa' }}</p>
                    <a href="{{ $person['url'] }}" target="_blank" class="btn btn-outline-danger btn-sm">Mais Detalhes</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center">
        <a href="{{ route('wanted.fbi', ['page' => $page+1, 'q' => $name]) }}" class="btn btn-danger">Próxima Página</a>
    </div>
</div>
</div>
</div>
    </div>
  </section>
</main>
@endsection
