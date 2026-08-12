
@extends('layouts.admin')
@extends('layouts.foto')

@section('content')

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Perfil</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Inicio</a></li>
          <li class="breadcrumb-item">Utilizador</li>
          <li class="breadcrumb-item active">Prerfil</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-4">

          <div class="card">

               @if(session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                  <div class="alert alert-danger">
                    <ul class="mb-0">
                      @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif


            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                @if($user->profile_photo_path)
                  <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="Profile" class="rounded-circle">
                @else
                  <img src="{{ asset('inicio/assets/sem-foto.webp') }}" alt="Profile" class="rounded-circle">
                @endif
              <h2>{{$user->pessoa->nome}}</h2>
              <h3>

                <div class="mb-3">
            <a href="{{ route('utilizador.exportar.pdf',$user->id ) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
            </a>
        </div>

              </h3>
            </div>
          </div>

        </div>

        <div class="col-xl-8">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Visão Geral</button>
                </li>

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Editar Perfil</button>
                </li>

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password"> Alterar Senha</button>
                </li>

              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">

                  <h5 class="card-title">Detalhes</h5>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Nome</div>
                    <div class="col-lg-9 col-md-8"> {{$user->pessoa->nome}} </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Nacionalidade</div>
                    <div class="col-lg-9 col-md-8">{{$user->pessoa->nacionalidade}}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Data de Nascimento</div>
                    <div class="col-lg-9 col-md-8">{{$user->pessoa->data_nascimento}}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">NIF</div>
                    <div class="col-lg-9 col-md-8">{{$user->nip}}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Profissão</div>
                    <div class="col-lg-9 col-md-8">{{$user->pessoa->profissao}}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Genero</div>
                    <div class="col-lg-9 col-md-8">{{$user->pessoa->sexo}}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">País</div>
                    <div class="col-lg-9 col-md-8">{{$user->pessoa->morada->pais}}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Endereço</div>
                    <div class="col-lg-9 col-md-8">{{$user->pessoa->morada->provincia}}, {{$user->pessoa->morada->municipio}}, {{$user->pessoa->morada->rua}}</div>
                  </div>





                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                  <!-- Profile Edit Form -->
         <form class="row g-3 needs-validation" method="POST" action="{{ route('utilizadores.update', $user->id) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <!-- Foto atual -->
            <div class="col-md-6">
              <div class="foto">
                @if($user->profile_photo_path)
                  <img src="{{ asset('storage/'.$user->profile_photo_path) }}" width="80px" id="imagem-preview" alt="Imagem Atual">
                @else
                  <img src="{{ asset('inicio/assets/sem-foto.webp') }}" width="80px" id="imagem-preview" alt="Imagem Preview">
                @endif
              </div>
              {{-- ------------------Foto------------------------- --}}
              <div class="form-floating mt-2">
                <input type="file" class="form-control mark" name="image" id="imagem" onchange="previewImagem()">
                <label for="floatingFoto">Anexar Nova Foto</label>
              </div>
              {{-- ------------------------------------------- --}}
            </div><br><p></p>

            <!-- Nome -->
            <div class="col-md-6">
              <label for="nome" class="form-label">Nome</label>
              <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome', $user->pessoa->nome) }}" required>
              <div class="invalid-feedback">Informe o nome.</div>
            </div>
             @can('acessar-AdminMax')
            <!-- BI--->{{--
            <div class="col-md-6">
              <label for="bi" class="form-label">BI (ex: 000000000LA000)</label>
              <input type="text" pattern="^\d{9}[A-Z]{2}\d{3}$" class="form-control" id="bi" name="bi" value="{{ old('bi', $user->pessoa->n_doc) }}" required>
              <div class="invalid-feedback">Digite o BI no padrão (000000000LA000).</div>
            </div>--}}
            @endcan
            <!-- Gênero -->
            <div class="col-md-4">
              <label for="genero" class="form-label">Gênero</label>
              <select class="form-select" id="genero" name="genero" required disabled>
                <option disabled value="">Escolha...</option>
                <option {{ $user->pessoa->sexo == 'Masculino' ? 'selected' : '' }} value="Masculino">Masculino</option>
                <option {{ $user->pessoa->sexo == 'Feminino' ? 'selected' : '' }} value="Feminino">Feminino</option>
              </select>
              <div class="invalid-feedback">Selecione o gênero.</div>
            </div>
            @can('acessar-AdminMax')
           {{--  <!-- NIP -->
            <div class="col-md-4">
              <label for="nip" class="form-label">NIP</label>
              <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $user->nip) }}" required>
              <div class="invalid-feedback">Informe o NIP.</div>
            </div> --}}
            @endcan
            <!-- Email -->
            <div class="col-md-4">
              <label for="email" class="form-label">Email</label>
              <input disabled type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
              <div class="invalid-feedback">Forneça um email válido.</div>
            </div>

            <!-- Tipo -->
            @can('acessar-admin'){{--
            <div class="col-md-6">
              <label for="tipo" class="form-label">Tipo</label>
              <select class="form-select" id="tipo" name="tipo" required>
                <option disabled value="">Escolha...</option>
                <option {{ $user->role == 'Admin' ? 'selected' : '' }} value="Admin">Admin</option>
                <option {{ $user->role == 'Operador' ? 'selected' : '' }} value="Operador">Operador</option>
               {{--   <option {{ $user->role == 'Fiscal' ? 'selected' : '' }} value="Fiscal">Fiscal</option>-}}
              </select>
              <div class="invalid-feedback">Escolha o tipo de usuário.</div>
            </div>--}}
            @endcan
            <!-- Data nascimento -->
             @can('acessar-admin')
            <div class="col-md-6">
              <label for="data_nascimento" class="form-label">Data de Nascimento</label>
              <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento', $user->pessoa->data_nascimento) }}" required>
              <div class="invalid-feedback">Informe a data de nascimento.</div>
            </div>
            @endcan
            <!-- Posto -->
            @can('acessar-AdminMax'){{--
            <div class="col-md-12">
              <label for="posto_id" class="form-label">Posto</label>
              <select class="form-select select2" id="posto_id" name="posto_id" required>
                <option disabled value="">Digite para procurar...</option>
                @foreach($postos as $posto)
                  <option value="{{ $posto->id }}" {{ $user->posto_id == $posto->id ? 'selected' : '' }}>
                    {{ $posto->nome }}
                  </option>
                @endforeach
              </select>
              <div class="invalid-feedback">Selecione o posto.</div>
            </div>--}}
            @endcan

            <!-- Senha
            <div class="col-md-6">
              <label for="senha" class="form-label">Nova Senha</label>
              <input type="password" class="form-control" id="senha" name="senha">
              <small class="text-muted">(Deixe em branco para manter a senha atual)</small>
            </div>
            -->
            <div class="col-12">
              <button class="btn btn-primary" type="submit">Salvar Alterações</button>
            </div>
          </form>
                </div>

                <div class="tab-pane fade pt-3" id="profile-settings">

                  <!-- Settings Form -->
                  <form>

                    <div class="row mb-3">
                      <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Email Notifications</label>
                      <div class="col-md-8 col-lg-9">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="changesMade" checked>
                          <label class="form-check-label" for="changesMade">
                            Changes made to your account
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="newProducts" checked>
                          <label class="form-check-label" for="newProducts">
                            Information on new products and services
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="proOffers">
                          <label class="form-check-label" for="proOffers">
                            Marketing and promo offers
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="securityNotify" checked disabled>
                          <label class="form-check-label" for="securityNotify">
                            Security alerts
                          </label>
                        </div>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form><!-- End settings Form -->

                </div>

                <div class="tab-pane fade pt-3" id="profile-change-password">
                  <!-- Change Password Form -->
                 <form method="POST" action="{{ route('password.change') }}">
                     @csrf


                    <div class="row mb-3">
                      <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Senha Atual</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="current_password" type="password" class="form-control" id="currentPassword" required>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">Nova Senha</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="new_password" type="password" class="form-control" id="newPassword" required>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="new_password" class="col-md-4 col-lg-3 col-form-label">Confirmar Nova Senha</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="new_password_confirmation" type="password" class="form-control" id="new_password" required>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Alterar Senha</button>
                    </div>
                  </form><!-- End Change Password Form -->

                </div>

              </div><!-- End Bordered Tabs -->

            </div>



          </div>
        </div>
      </div>
    </section>

  </main><!-- End #main -->
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
    $('.select2').select2({
      placeholder: "Digite para procurar...",
      allowClear: true
    });
  });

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
@endpush


@endsection
