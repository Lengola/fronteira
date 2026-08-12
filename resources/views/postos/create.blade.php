@extends('layouts.admin')

@section('content')
<main id="main" class="main">

<div class="pagetitle">
  <h1>Cadastro de Posto de Guarda-Fronteira</h1>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-10">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Formulário</h5>

          <form class="row g-3 needs-validation" novalidate method="POST" action="{{ route('postos.store') }}" >
            @csrf

            <div class="col-md-6">
              <label for="nome" class="form-label">Nome do Posto</label>
              <input type="text" class="form-control" id="nome" name="nome" required>
              <div class="invalid-feedback">Informe o nome do posto.</div>
            </div>

            <div class="col-md-3">
              <label for="latitude" class="form-label">Latitude</label>
              <input type="text" class="form-control" id="latitude" name="latitude" required>
            </div>

            <div class="col-md-3">
              <label for="longitude" class="form-label">Longitude</label>
              <input type="text" class="form-control" id="longitude" name="longitude" required>
            </div>



                    <div class="col-md-3">
                      <input type="text" name="provincia" value="{{ old('provincia') }}" class="form-control" placeholder="Província">
                    </div>
                    <div class="col-md-3">
                      <input type="text" name="municipio" value="{{ old('municipio') }}" class="form-control" placeholder="Município">
                    </div>
                    <div class="col-md-3">
                      <input type="text" name="bairro" value="{{ old('bairro') }}" class="form-control" placeholder="Bairro">
                    </div>
                    <div class="col-md-3">
                      <input type="text" name="rua" value="{{ old('rua') }}" class="form-control" placeholder="Rua">
                    </div>
                    <div class="col-md-3">
                      <textarea name="desc_morada" class="form-control" placeholder="Descrição">{{ old('desc_morada') }}</textarea>
                    </div>
                  </div>


            <div class="col-12">
              <button type="button" class="btn btn-secondary mb-2" onclick="getCurrentLocation()">
                <i class="bi bi-geo-alt-fill"></i> Usar localização atual
              </button>
              <div id="map" style="height: 400px; border: 1px solid #ccc;"></div>
            </div>

            <div class="col-md-4">
              <label for="tipo" class="form-label">Tipo do Posto</label>
              <select class="form-select" id="tipo" name="tipo" required>
                <option selected disabled value="">Escolha...</option>
                <option>Rodoviário</option>
                <option>Aéreo</option>
                <option>Marítimo</option>
              </select>
              <div class="invalid-feedback">Escolha o tipo do posto.</div>
            </div>

            <div class="col-md-4">
              <label for="estado" class="form-label">Estado</label>
              <select class="form-select" id="estado" name="estado" required>
                <option selected disabled value="">Escolha...</option>
                <option value="Ativo">Ativo</option>
                <option value="Inativo">Inativo</option>
              </select>
              <div class="invalid-feedback">Escolha o estado.</div>
            </div>

            <div class="col-12">
              <label for="anotacoes" class="form-label">Anotação</label>
              <textarea class="form-control" id="anotacoes" name="anotacoes" rows="3"></textarea>
            </div>

            <div class="col-12">
              <button class="btn btn-primary" type="submit">
                <i class="bi bi-save"></i> Salvar Posto
              </button>
            </div>
          </form>

        </div>
      </div>

    </div>
  </div>
</section>
</main>

{{-- Leaflet CDN --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();

// Inicia o mapa centrado em Angola
var map = L.map('map').setView([-11.2027, 17.8739], 5);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 18,
}).addTo(map);

var marker = null;

// Clique no mapa para atualizar campos e marcador
map.on('click', function(e) {
  updateLocation(e.latlng.lat, e.latlng.lng);
});

// Botão para pegar localização atual via navegador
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

// Atualiza inputs e o marcador
function updateLocation(lat, lng) {
  document.getElementById('latitude').value = lat.toFixed(6);
  document.getElementById('longitude').value = lng.toFixed(6);
  if (marker) {
    marker.setLatLng([lat, lng]);
  } else {
    marker = L.marker([lat, lng]).addTo(map);
  }
  map.setView([lat, lng], 15);
}
</script>
@endsection
