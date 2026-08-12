<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Detalhes do Utilizador</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 40px;
      color: #333;
    }
    .container {
      border: 1px solid #ccc;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .profile-header {
      display: flex;
      align-items: center;
      margin-bottom: 30px;
    }
    .profile-header img {
      width: 120px;
      height: 120px;
      border-radius: 60px;
      object-fit: cover;
      margin-right: 30px;
      border: 4px solid #007bff;
    }
    .profile-header h2 {
      margin: 0;
      color: #007bff;
    }
    .row {
      margin-bottom: 15px;
    }
    .label {
      font-weight: bold;
      color: #555;
      width: 180px;
      display: inline-block;
    }
    .value {
      display: inline-block;
      color: #000;
    }
    .title {
      text-align: center;
      margin-bottom: 25px;
      font-size: 24px;
      color: #007bff;
      border-bottom: 2px solid #007bff;
      padding-bottom: 10px;
    }
    .header img {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }
        .header h1, .header h2, .header h3 {
            margin: -1px 0;
        }
         .header {
            text-align: center;
            margin-bottom: 20px;
        }
  </style>
</head>
<body>

  <div class="header">
    <img src="{{ public_path('inicio/assets/img/icon/pgf.png') }}" alt="Logotipo">
    <h2>República de Angola</h2>
    <h3>Ministério do Interior</h3>
    <h3>Polícia Guarda Fronteira</h3> 
    <p></p>  
    <div class=""><h1>Ficha do Utilizador<h1></div>
  </div>
  

<div class="container">
  
@php 
    $fotoCaminho = public_path('storage/' . $user->profile_photo_path);
    $fotoPadrao = public_path('assets/img/Camera.JPG'); // coloque essa imagem em public/imagens/
    $fotoFinal = (!empty($user->profile_photo_path) && file_exists($fotoCaminho)) ? $fotoCaminho : $fotoPadrao;
@endphp


  <div class="profile-header">
    <img src="{{$fotoFinal}}" alt="Foto do Utilizador">
    <div>
      <h2>{{ $user->pessoa->nome }}</h2>
      <p><b><strong><b>NIP</b>:</strong> {{ $user->nip }} </b></p>
      <p><strong>Tipo:</strong> {{ $user->role}}</p>
    </div>
  </div>

  <div class="row"><span class="label">Posto:</span><span class="value">{{ $user->posto->nome }}, {{ $user->pessoa->morada->provincia }}, {{ $user->pessoa->morada->municipio }}</span></div>
  <div class="row"><span class="label">Nome:</span><span class="value">{{ $user->pessoa->nome }}</span></div>
  <div class="row"><span class="label">Nacionalidade:</span><span class="value">{{ $user->pessoa->nacionalidade }}</span></div>
  <div class="row"><span class="label">Data de Nascimento:</span><span class="value">{{ $user->pessoa->data_nascimento }}</span></div>
  <div class="row"><span class="label">Gênero:</span><span class="value">{{ $user->pessoa->sexo }}</span></div>
  <div class="row"><span class="label">País:</span><span class="value">{{ $user->pessoa->morada->pais ?? '-' }}</span></div>
  <div class="row"><span class="label">Endereço:</span>
    <span class="value">
      {{ $user->pessoa->morada->provincia ?? '' }},
      {{ $user->pessoa->morada->municipio ?? '' }},
      {{ $user->pessoa->morada->rua ?? '' }}
    </span>
  </div>

</div>

</body>
</html>
