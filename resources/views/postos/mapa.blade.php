@extends('layouts.admin')

@section('content')
<main id="main" class="main">
  <div class="pagetitle">
    <h1>📍 Mapa Interativo dos Postos</h1>
  </div>

  <section class="section">
    <div class="card">
      <div class="card-body">
        <div id="map" style="height: 600px; width: 100%; border-radius: 10px;"></div>
      </div>
    </div>
  </section>
</main>

{{-- Leaflet e Estilos Modernos --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
  // Inicializa o mapa centralizado em Angola
  var map = L.map('map').setView([-11.2027, 17.8739], 6);

  // Camada de mapa mais moderna e detalhada (Carto Voyager)
  L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; <a href="https://carto.com/">CARTO</a> contributors',
    maxZoom: 18
  }).addTo(map);

  // Ícone personalizado
  var iconPosto = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
    iconSize: [30, 30],
    iconAnchor: [15, 30],
    popupAnchor: [0, -30]
  });

  // Dados dos postos vindos do Laravel
  var postos = @json($postos);

  // Adiciona marcador para cada posto
  postos.forEach(function(posto) {
    if (posto.latitude && posto.longitude) {
      L.marker([posto.latitude, posto.longitude], { icon: iconPosto })
        .addTo(map)
        .bindPopup(
          `<strong>${posto.nome}</strong><br>
          Tipo: ${posto.tipo}<br>
          Estado: ${posto.estado}`
        );
    }
  });
</script>
@endsection
