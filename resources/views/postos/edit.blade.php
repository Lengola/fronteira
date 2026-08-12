@extends('layouts.admin')

@section('content')
<main id="main" class="main">

  <div class="pagetitle">
    <h1>Editar Posto de Guarda-Fronteira</h1>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-10">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Formulário de Edição</h5>

            <form class="row g-3 needs-validation" novalidate method="POST" action="{{ route('postos.update', $posto->id) }}">
              @csrf
              @method('PUT')

              <div class="col-md-6">
                <label for="nome" class="form-label">Nome do Posto</label>
                <input type="text" class="form-control" id="nome" name="nome" value="{{ $posto->nome }}" required>
              </div>

              <div class="col-md-3">
                <label for="latitude" class="form-label">Latitude</label>
                <input type="text" class="form-control" id="latitude" name="latitude" value="{{ $posto->latitude }}" required>
              </div>

              <div class="col-md-3">
                <label for="longitude" class="form-label">Longitude</label>
                <input type="text" class="form-control" id="longitude" name="longitude" value="{{ $posto->longitude }}" required>
              </div>

              <div class="col-md-6">
                <label for="localizacao" class="form-label">Localização</label>
                <input type="text" class="form-control" id="localizacao" name="localizacao" value="{{ $posto->localizacao }}" required>
              </div>

              <div class="col-12">
                <button type="button" class="btn btn-secondary mb-2" onclick="getCurrentLocation()">
                  <i class="bi bi-geo-alt-fill"></i> Atualizar com localização atual
                </button>
                <div id="map" style="height: 400px; border: 1px solid #ccc;"></div>
              </div>

              <div class="col-md-4">
                <label for="tipo" class="form-label">Tipo do Posto</label>
                <select class="form-select" id="tipo" name="tipo" required>
                  <option disabled value="">Escolha...</option>
                  <option value="Rodoviário" {{ $posto->tipo == 'Rodoviário' ? 'selected' : '' }}>Rodoviário</option>
                  <option value="Aéreo" {{ $posto->tipo == 'Aéreo' ? 'selected' : '' }}>Aéreo</option>
                  <option value="Marítimo" {{ $posto->tipo == 'Marítimo' ? 'selected' : '' }}>Marítimo</option>
                </select>
              </div>

              <div class="col-md-4">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado" required>
                  <option disabled value="">Escolha...</option>
                  <option value="Ativo" {{ $posto->estado == 'Ativo' ? 'selected' : '' }}>Ativo</option>
                  <option value="Inativo" {{ $posto->estado == 'Inativo' ? 'selected' : '' }}>Inativo</option>
                </select>
              </div>

              <div class="col-12">
                <label for="anotacoes" class="form-label">Anotação</label>
                <textarea class="form-control" id="anotacoes" name="anotacoes" rows="3">{{ $posto->desc }}</textarea>
              </div>

              <div class="col-12">
                <button class="btn btn-primary" type="submit">
                  <i class="bi bi-check-circle"></i> Atualizar Posto
                </button>
              </div>
            </form>

          </div>
        </div>

      </div>
    </div>
  </section>
</main>

{{-- Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
(function () {
  'use strict';
  var forms = document.querySelectorAll('.needs-validation');
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();

var map = L.map('map').setView([{{ $posto->latitude }}, {{ $posto->longitude }}], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);

var marker = L.marker([{{ $posto->latitude }}, {{ $posto->longitude }}]).addTo(map);

// Clique no mapa
map.on('click', function(e) {
  updateLocation(e.latlng.lat, e.latlng.lng);
});

// Localização atual
function getCurrentLocation() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function (position) {
      updateLocation(position.coords.latitude, position.coords.longitude);
    }, function () {
      alert('Não foi possível obter sua localização.');
    });
  } else {
    alert('Geolocalização não suportada pelo navegador.');
  }
}

// Atualiza
function updateLocation(lat, lng) {
  document.getElementById('latitude').value = lat.toFixed(6);
  document.getElementById('longitude').value = lng.toFixed(6);
  marker.setLatLng([lat, lng]);
  map.setView([lat, lng], 15);
}
</script>
@endsection
