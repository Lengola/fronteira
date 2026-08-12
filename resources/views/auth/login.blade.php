<x-guest-layout>
  <head>
    <title>Portal | Polícia de Guarda Fronteira</title>
    <meta name="description" content="Sistema de Acesso da Polícia de Guarda Fronteira">
    <meta name="keywords" content="Polícia, Guarda Fronteira, Segurança, Angola">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="{{ asset('inicio/assets/img/icon/pgf.png') }}">
<link rel="shortcut icon" href="{{ asset('inicio/assets/img/icon/pgf.png') }}">

    <!-- Vendor CSS -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
      body {
        background: #f5f8ff;
        font-family: 'Segoe UI', sans-serif;
      }

      .logo-mini {
        width: 160px;
        height: auto;
        display: block;
        margin: 0 auto 10px auto;
        border-radius: 12px;
        transition: transform 0.3s ease;
      }

      .logo-mini:hover {
        transform: scale(1.04);
      }

      .login-box {
        background: #fff;
        border-radius: 18px;
        padding: 25px 30px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        max-width: 360px;
        width: 100%;
        margin-top: 40px;
        animation: fadeInDown 0.6s ease-in-out;
      }

      @keyframes fadeInDown {
        from {
          opacity: 0;
          transform: translateY(-25px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .form-control {
        border-radius: 10px;
      }

      .form-control:focus {
        border-color: #4154f1;
        box-shadow: 0 0 0 0.2rem rgba(65, 84, 241, 0.2);
      }

      .btn-primary {
        background-color: #4154f1;
        border: none;
        padding: 10px 24px;
        font-weight: 500;
        border-radius: 10px;
        transition: 0.3s;
      }

      .btn-primary:hover {
        background-color: #2e3df1;
      }

      .underline:hover {
        text-decoration: underline;
      }

      .login-header h5 {
        font-size: 18px;
        font-weight: 600;
        color: #4154f1;
      }

      .login-header small {
        font-size: 12px;
        color: #6c757d;
      }
    </style>
  </head>

  <main>
    <div class="container d-flex justify-content-center align-items-start py-5">
      <div class="login-box text-center">

        <img src="{{ asset('inicio/assets/img/icon/pgf.png')}}" alt="PGF" class="logo-mini">

        <div class="login-header mb-3">
          <h5>Portal da Polícia de Guarda Fronteira</h5>
          <small>Acesso restrito</small>
        </div>

        @if (session('status'))
          <div class="alert alert-success mt-2">
            {{ session('status') }}
          </div>
        @endif
        <!-- Mensagens de erro -->
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                  @if ($error == "These credentials do not match our records.")
                      <p>As credenciais fornecidas não correspondem aos nossos registros.</p>
                  @else
                      <p>{{ $error }}</p>
                  @endif

                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="mb-3 text-start">
            <x-label for="email" value="{{ __('Utilizador') }}" />
            <x-input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus />
          </div>

          <div class="mb-3 text-start">
            <x-label for="password" value="{{ __('Palavra-passe') }}" />
            <x-input id="password" class="form-control" type="password" name="password" required />
          </div>

          <div class="form-check text-start mb-3">
            <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
            <label class="form-check-label" for="remember_me">
              {{ __('Manter sessão iniciada') }}
            </label>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
              <a class="text-muted small underline" href="{{ route('password.request') }}">
                {{ __('Esqueceu a senha?') }}
              </a>
            @endif

            <x-button class="btn btn-primary">
              {{ __('Iniciar sessão') }}
            </x-button>
          </div>
        </form>

        <div class="mt-4 text-muted small">
          &copy; {{ date('Y') }} Polícia de Guarda Fronteira
        </div>
      </div>
    </div>
  </main>

  <!-- JS Files -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
</x-guest-layout>
