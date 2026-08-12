
{{-- E so para teste pode ser apagado --}}
@extends('layouts.foto')

@section('foto')

  <div class="upload-area" id="uploadArea">
    <p class="upload-text">Clique ou arraste uma imagem aqui</p>
    <img  id="previewImage" alt="Pré-visualização da Imagem">
    <input type="file" id="fileInput" name="image" accept="image/*">
  </div>

@endsection
