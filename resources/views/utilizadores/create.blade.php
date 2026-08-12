@extends('layouts.admin')
@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
@endpush

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Cadastrar Usuário</h1>
  </div>

  <section class="section">
    <div class="col-lg-8 mx-auto">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Novo Usuário</h5>

          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif
          @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
          @endif
          @if ($errors->any())
            <div class="alert alert-warning">
              <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form class="row g-3 needs-validation" method="POST" action="{{ route('utilizadores.store') }}" enctype="multipart/form-data" novalidate>
            @csrf

            <!-- Foto -->
            <div class="col-md-6">
              <div class="foto mb-2">
                <img src="{{ asset('assets/img/Camera.JPG') }}" width="80px" id="imagem-preview" alt="Imagem Preview">
              </div>
              <div class="form-floating">
                <input type="file" class="form-control mark" name="image" id="imagem" onchange="previewImagem()">
                <label for="imagem">Anexar Foto</label>
              </div>
            </div>

            <!-- Nome -->
            <div class="col-md-6">
              <label for="nome" class="form-label">Nome</label>
              <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome') }}" required>
            </div>

            <!-- BI -->
            <div class="col-md-6">
              <label for="bi" class="form-label">Nº Documento (BI)</label>
              <input type="text" class="form-control" id="bi" name="bi" value="{{ old('bi') }}">
            </div>

            <!-- Gênero -->
            <div class="col-md-4">
              <label for="genero" class="form-label">Gênero</label>
              <select class="form-select" id="genero" name="genero" required>
                <option selected disabled value="">Escolha...</option>
                <option @if(old('genero') == 'Masculino') selected @endif>Masculino</option>
                <option @if(old('genero') == 'Feminino') selected @endif>Feminino</option>
              </select>
            </div>

            <!-- Data Nascimento -->
            <div class="col-md-4">
              <label for="data_nascimento" class="form-label">Data de Nascimento</label>
              <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento') }}" required>
            </div>

            <!-- NIP -->
            <div class="col-md-4">
              <label for="nip" class="form-label">NIP</label>
              <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip') }}" required>
            </div>

            <!-- Email -->
            <div class="col-md-6">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <!-- Tipo -->
            <div class="col-md-6">
              <label for="tipo" class="form-label">Tipo</label>
              <select class="form-select" id="tipo" name="tipo" required>
                <option selected disabled value="">Escolha...</option>
                <option @if(old('tipo') == 'Admin') selected @endif>Admin</option>
                <option @if(old('tipo') == 'Operador') selected @endif>Operador</option>
                <option @if(old('tipo') == 'Fiscal') selected @endif>Fiscal</option>
              </select>
            </div>

            <!-- Posto -->
            <div class="col-md-12">
              <label for="posto_id" class="form-label">Posto</label>
              <select class="form-select select2" id="posto_id" name="posto_id" required>
                <option selected disabled value="">Digite para procurar...</option>
                @foreach($postos as $posto)
                  <option value="{{ $posto->id }}" @if(old('posto_id') == $posto->id) selected @endif>{{ $posto->nome }}</option>
                @endforeach
              </select>
            </div>

            <!-- Senha
            <div class="col-md-6">
              <label for="senha" class="form-label">Senha</label>
              <input type="password" class="form-control" id="senha" name="senha" required>
            </div> -->

            <!-- Botão para abrir modal da morada -->
            <div class="col-12">
              <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalMorada">
                Cadastrar Morada
              </button>
            </div>

            <div class="col-12 mt-3">
              <button class="btn btn-primary" type="submit">Salvar</button>
            </div>

            <!-- Campos da Morada escondidos, via modal -->
            <div class="modal fade" id="modalMorada" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Cadastrar Morada</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-2">
                      <input type="text" name="pais" value="{{ old('pais') }}" class="form-control" placeholder="País">
                    </div>
                    <div class="mb-2">
                      <input type="text" name="provincia" value="{{ old('provincia') }}" class="form-control" placeholder="Província">
                    </div>
                    <div class="mb-2">
                      <input type="text" name="municipio" value="{{ old('municipio') }}" class="form-control" placeholder="Município">
                    </div>
                    <div class="mb-2">
                      <input type="text" name="bairro" value="{{ old('bairro') }}" class="form-control" placeholder="Bairro">
                    </div>
                    <div class="mb-2">
                      <input type="text" name="rua" value="{{ old('rua') }}" class="form-control" placeholder="Rua">
                    </div>
                    <div class="mb-2">
                      <textarea name="desc_morada" class="form-control" placeholder="Descrição">{{ old('desc_morada') }}</textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                  </div>
                </div>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </section>
</main>
<script>
  function previewImagem() {
    var input = document.getElementById('imagem');
    var imagemPreview = document.getElementById('imagem-preview');
    if (input.files && input.files[0]) {
      var leitor = new FileReader();
      leitor.onload = function(e) {
        imagemPreview.src = e.target.result;
      }
      leitor.readAsDataURL(input.files[0]);
    }
  }
</script>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
$(document).ready(function() {
  $('.select2').select2({
    placeholder: "Digite para procurar...",
    allowClear: true
  });
});
</script>
@endpush


@endsection
