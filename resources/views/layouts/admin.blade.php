<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">

        <title>Dashboard - NiceAdmin Bootstrap Template</title>
        <meta content="" name="description">
        <meta content="" name="keywords">

       <!-- Favicons -->
  <link href="{{ asset('inicio/assets/img/icon/pgf.png')}}" rel="icon">
  <link href="{{ asset('inicio/assets/img/icon/pgf.png')}}" rel="apple-touch-icon">

        <!-- Google Fonts -->
        <link href="https://fonts.gstatic.com" rel="preconnect">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

        <!-- Vendor CSS Files -->
        <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/quill/quill.snow.css')}}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/quill/quill.bubble.css')}}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/simple-datatables/style.css')}}" rel="stylesheet">

        <!-- Template Main CSS File -->
        <link href="{{ asset('assets/css/style.css')}}" rel="stylesheet">

        <!-- =======================================================
        * Template Name: NiceAdmin - v2.2.0
        * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
        * Author: BootstrapMade.com
        * License: https://bootstrapmade.com/license/
        ======================================================== -->


    </head>

    <body>


        <!-- ======= Header ======= -->
        <header id="header" class="header fixed-top d-flex align-items-center">

            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('inicio') }}" class="logo d-flex align-items-center">
                     <img src="{{ asset('inicio/assets/img/icon/pna.png')}}" alt="Logo" class="logo-mini">
                    <span class="d-none d-lg-block">CNPGF</span>
                     <img src="{{ asset('inicio/assets/img/icon/pgf.png')}}" alt="Logo" class="logo-mini">
                </a>
                <i class="bi bi-list toggle-sidebar-btn"></i>
            </div><!-- End Logo --

            <div class="search-bar">
                <form class="search-form d-flex align-items-center" method="POST" action="#">
                    <input type="text" name="query" placeholder="Search" title="Enter search keyword">
                    <button type="submit" title="Search"><i class="bi bi-search"></i></button>
                </form>
            </div><!--End Search Bar -->

            <nav class="header-nav ms-auto">
                <ul class="d-flex align-items-center">

                    <li class="nav-item d-block d-lg-none">
                        <a class="nav-link nav-icon search-bar-toggle " href="#">
                            <i class="bi bi-search"></i>
                        </a>
                    </li><!-- End Search Icon-->



                    <!--li class="nav-item dropdown">

                        <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-bell"></i>
                            <span class="badge bg-primary badge-number">4</span>
                        </a><!-- End Notification Icon -->

                        <!--ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
                            <li class="dropdown-header">
                                You have 4 new notifications
                                <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="notification-item">
                                <i class="bi bi-exclamation-circle text-warning"></i>
                                <div>
                                    <h4>Lorem Ipsum</h4>
                                    <p>Quae dolorem earum veritatis oditseno</p>
                                    <p>30 min. ago</p>
                                </div>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="notification-item">
                                <i class="bi bi-x-circle text-danger"></i>
                                <div>
                                    <h4>Atque rerum nesciunt</h4>
                                    <p>Quae dolorem earum veritatis oditseno</p>
                                    <p>1 hr. ago</p>
                                </div>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="notification-item">
                                <i class="bi bi-check-circle text-success"></i>
                                <div>
                                    <h4>Sit rerum fuga</h4>
                                    <p>Quae dolorem earum veritatis oditseno</p>
                                    <p>2 hrs. ago</p>
                                </div>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="notification-item">
                                <i class="bi bi-info-circle text-primary"></i>
                                <div>
                                    <h4>Dicta reprehenderit</h4>
                                    <p>Quae dolorem earum veritatis oditseno</p>
                                    <p>4 hrs. ago</p>
                                </div>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li class="dropdown-footer">
                                <a href="#">Show all notifications</a>
                            </li>

                        </ul><!-- End Notification Dropdown Items -->

                    <!--/li><!-- End Notification Nav -->





                    <!--li class="nav-item dropdown">

                        <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-chat-left-text"></i>
                            <span class="badge bg-success badge-number">3</span>
                        </a><!-- End Messages Icon -->

                        <!--ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
                            <li class="dropdown-header">
                                You have 3 new messages
                                <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="message-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/messages-1.jpg')}}" alt="" class="rounded-circle">
                                    <div>
                                        <h4>Maria Hudson</h4>
                                        <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                                        <p>4 hrs. ago</p>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="message-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/messages-2.jpg')}}" alt="" class="rounded-circle">
                                    <div>
                                        <h4>Anna Nelson</h4>
                                        <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                                        <p>6 hrs. ago</p>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="message-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/messages-3.jpg')}}" alt="" class="rounded-circle">
                                    <div>
                                        <h4>David Muldon</h4>
                                        <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                                        <p>8 hrs. ago</p>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="dropdown-footer">
                                <a href="#">Show all messages</a>
                            </li>

                        </ul><!-- End Messages Dropdown Items -->

                    <!--/li><!-- End Messages Nav -->

                    <li class="nav-item dropdown pe-3">

                        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">

                            @if (Auth::user()->profile_photo_path)
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Profile" class="rounded-circle">

                            @else
                            <img src="{{ asset('inicio/assets/sem-foto.webp')}}" alt="Usuário sem foto" class="w-10 h-10 rounded-full">
                            @endif


                           <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->pessoa->nome }}</span>
                        </a><!-- End Profile Iamge Icon -->

                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                            <li class="dropdown-header">
                                <h6>{{ Auth::user()->role }}{{-- Auth::user()->pessoa->nome --}}</h6>
                                <span></span>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('utilizadores.edit', auth()->user()->id) }}">
                                    <i class="bi bi-person"></i>
                                    <span>Meu perfil</span>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <!--
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                                    <i class="bi bi-gear"></i>
                                    <span>Account Settings</span>
                                </a>
                            </li>-->
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <i class="bi bi-question-circle"></i>
                                    <span>Precisas de ajuda?</span>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>




                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                     @csrf
                                     <button class="dropdown-item d-flex align-items-center" type="submit"><i class="bi bi-box-arrow-right"></i>
                                        <span>Terminar sessão</span></button>

                                    </a>
                                </form>
                            </li>

                        </ul><!-- End Profile Dropdown Items -->
                    </li><!-- End Profile Nav -->

                </ul>
            </nav><!-- End Icons Navigation -->

        </header><!-- End Header -->




        <aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link" href="{{route('dashboard')}}">
        <i class="bi bi-grid"></i>
        <span>Plataforma de gestão</span>
      </a>
    </li>
    <!-- Fronteiras -->
    @can('acessar-admin')
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#border-nav1" data-bs-toggle="collapse" href="#">
        <i class="bi bi-shield-lock"></i><span>Noticia</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="border-nav1" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li><a href="{{route('noticias.create')}}"><i class="bi bi-circle"></i><span>Adicionar Noticias</span></a></li>
        <li><a href="{{route('noticias')}}"><i class="bi bi-circle"></i><span>Noticias</span></a></li>
      </ul>
    </li>
    @endcan

    <!-- Fronteiras -->
    @can('acessar-admin')
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#border-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-shield-lock"></i><span>Fronteiras</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="border-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
         @can('acessar-AdminMax')
            <li><a href="{{route('postos.index')}}"><i class="bi bi-circle"></i><span>Postos de Fronteira</span></a></li>
        @endcan
        <li><a href="{{route('utilizadores.index1')}}"><i class="bi bi-circle"></i><span>Utilizadores do Sistema</span></a></li>
         @can('acessar-AdminMax')
            <li><a href="{{route('postos.mapa')}}"><i class="bi bi-circle"></i><span>Mapa</span></a></li>
        @endcan
      </ul>
    </li>
    @endcan

    <!-- Operações -->
    @can('acessar-Fiscal')
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#operations-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-flag"></i><span><!--Operações--> Actividades</span><i class="bi bi-chevron-down ms-auto"></i>
      </a><!--movimentos.index --->
      <ul id="operations-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li><a href="{{route('registro_movimentos.create')}}"><i class="bi bi-circle"></i><span>Cadastrar Movimento</span></a></li>
        <li><a href="{{route('registro_movimentos.index')}}"><i class="bi bi-circle"></i><span>Movimentos</span></a></li>
        <li><a href="#"><i class="bi bi-circle"></i><span>    </span></a></li>
      </ul>
    </li>
    @endcan

    <!-- Ocorrências -->
    <!--li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#occurrences-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-journal-check"></i><span>Ocorrências</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="occurrences-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li><a href="apreensoes.html"><i class="bi bi-circle"></i><span>Apreensões</span></a></li>
        <li><a href="detencoes.html"><i class="bi bi-circle"></i><span>Detenções</span></a></li>
        <li><a href="notificacoes.html"><i class="bi bi-circle"></i><span>Notificações</span></a></li>
      </ul>
    </li-->
    {{--@can('acessar-Fiscal')
    <!-- Documentos -->
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#documents-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-file-earmark-text"></i><span>Documentos</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="documents-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li><a href="#"><i class="bi bi-circle"></i><span>Bilhete de Identidade</span></a></li>
        <li><a href="#"><i class="bi bi-circle"></i><span>Passaportes</span></a></li>
        <li><a href="#"><i class="bi bi-circle"></i><span>     </span></a></li>
      </ul>
    </li>
    @endcan--}}

    <!-- Equipamentos
    @can('acessar-admin')
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#equipments-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-truck"></i><span>Equipamentos</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="equipments-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li><a href="{{route('meios.create')}}"><i class="bi bi-circle"></i><span>Cadastrar</span></a></li>
        <li><a href="{{route('meios.index')}}"><i class="bi bi-circle"></i><span>Equipamentos</span></a></li>
      </ul>
    </li>-->
    @endcan

    <!-- Relatórios -->
    @can('acessar-admin')
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#reports-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-bar-chart"></i><span>Relatórios</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="reports-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @can('acessar-AdminMax')
            <li><a href="{{route('relatorios.estatisticas')}}"><i class="bi bi-circle"></i><span>Estatísticas</span></a></li>
        @endcan
        <li><a href="{{route('relatorios.movimentos')}}"><i class="bi bi-circle"></i><span>Relatório</span></a></li>
      </ul>
    </li>
    @endcan

    <li class="nav-heading">Utilizadores</li>
    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('utilizadores.edit', auth()->user()->id) }}">
        <i class="bi bi-person"></i>
        <span>Perfil</span>
      </a>
    </li>

    <li class="nav-heading">Listas de Procurados</li>
    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('wanted.fbi', auth()->user()->id) }}">
        <i class="bi bi-person"></i>
        <span>FBI</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('wanted.cia', auth()->user()->id) }}">
        <i class="bi bi-person"></i>
        <span>CIA</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('wanted.interpol', auth()->user()->id) }}">
        <i class="bi bi-person"></i>
        <span>interpol</span>
      </a>
    </li>


   {{-- @can('acessar-Operador')
    <li class="nav-item">
      <a class="nav-link collapsed" href="">
        <i class="bi bi-envelope"></i>
        <span>Contactos de Colaboradores</span>
      </a>
    </li>
    @endcan--}}

  </ul>

</aside><!-- End Sidebar -->


        <!--main id="main" class="main"-->
             @yield('content')
        <!--/main-><!-- End #main -->

        <!-- ======= Footer ======= -->
        <footer id="footer" class="footer">
            <div class="copyright">
                &copy; Copyright <strong><span>Lengola Simão</span></strong>. All Rights Reserved
            </div>
                    </footer><!-- End Footer -->

        <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

         <!-- Vendor JS Files -->
        <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
        <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{ asset('assets/vendor/chart.js/chart.min.js')}}"></script>
        <script src="{{ asset('assets/vendor/echarts/echarts.min.js')}}"></script>
        <script src="{{ asset('assets/vendor/quill/quill.min.js')}}"></script>
        <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js')}}"></script>
        <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js')}}"></script>
        <script src="{{ asset('assets/vendor/php-email-form/validate.js')}}"></script>



        <!-- Template Main JS File -->
        <script src="{{ asset('assets/js/main.js')}}"></script>




    </body>

</html>
