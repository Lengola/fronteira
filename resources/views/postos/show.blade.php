@extends('layouts.admin')

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
  #map {
    width: 100%;
    height: 350px;
    border-radius: 8px;
    margin-top: 15px;
  }
</style>


@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Detalhes do Posto</h1>
  </div>

  <section class="section">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="card-title">📍 {{ $posto->nome }}</h5>

        <div class="row mb-4">
          <div class="col-md-6">
            <h6 class="text-primary border-bottom pb-1">Informações Gerais</h6>
            <p><strong>Tipo:</strong> {{ $posto->tipo }}</p>
            <p><strong>Estado:</strong> 
              <span class="badge {{ $posto->estado === 'Ativo' ? 'bg-success' : 'bg-secondary' }}">
                {{ $posto->estado }}
              </span>
            </p>
            <p><strong>Latitude:</strong> {{ $posto->latitude }}</p>
            <p><strong>Longitude:</strong> {{ $posto->longitude }}</p>
            <p><strong>Descrição:</strong> {{ $posto->desc ?? '—' }}</p>
          </div>

          <div class="col-md-6">
            <h6 class="text-primary border-bottom pb-1">📌 Morada</h6>
            @if ($posto->morada)
              <p><strong>País:</strong> {{ $posto->morada->pais ?? '—' }}</p>
              <p><strong>Província:</strong> {{ $posto->morada->provincia ?? '—' }}</p>
              <p><strong>Município:</strong> {{ $posto->morada->municipio ?? '—' }}</p>
              <p><strong>Bairro:</strong> {{ $posto->morada->bairro ?? '—' }}</p>
              <p><strong>Rua:</strong> {{ $posto->morada->rua ?? '—' }}</p>
            @else
              <p class="text-muted">Morada não cadastrada.</p>
            @endif
          </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
         

          <div>
            <a href="{{ route('postos.edit', $posto->id) }}" class="btn btn-warning me-2">
              <i class="bi bi-pencil-square"></i> Editar
            </a>

            <form action="{{ route('postos.destroy', $posto->id) }}" method="POST" class="d-inline">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger" onclick="return confirm('Deseja realmente excluir este posto?')">
                <i class="bi bi-trash"></i> Eliminar
              </button>
            </form>
          </div>

        </div>
            <p></p>
            <h6 class="text-primary border-bottom pb-2">🗺️ Localização no Mapa</h6>
            <div id="map"></div>


      </div>
    </div>
  </section>
</main>
@endsection

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var latitude = {{ $posto->latitude }};
    var longitude = {{ $posto->longitude }};

    var map = L.map('map').setView([latitude, longitude], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([latitude, longitude]).addTo(map)
      .bindPopup("<b>{{ $posto->nome }}</b><br>{{ $posto->tipo }}")
      .openPopup();
  });
</script>
