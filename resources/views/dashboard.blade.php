@extends('layouts.admin')
@section('content')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Polícia de Guarda Fronteira</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Visão Geral</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <!-- Movimentos Ilegais -->
            <div class="col-lg-3 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Movimentos Ilegais</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-exclamation-circle text-danger"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $ilegais ?? 0 }}</h6>
                                <span class="text-muted small pt-2 ps-1">Registros</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @can('acessar-admin')
            <!-- Utilizadores -->
            <div class="col-lg-3 col-md-6">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Utilizadores</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-people-fill text-info"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalUsers ?? 0 }}</h6>
                                <span class="text-muted small pt-2 ps-1">Cadastrados</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Postos Rodoviários -->
            <div class="col-lg-3 col-md-6">
    <div class="card info-card">
        <div class="card-body">
            <h5 class="card-title">Postos Rodoviários</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-truck text-primary"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $rodoviario ?? 0 }}</h6>
                    <span class="text-muted small pt-2 ps-1">Unidades</span>
                </div>
            </div>
        </div>
    </div>
</div>


           <div class="col-lg-3 col-md-6">
    <div class="card info-card">
        <div class="card-body">
            <h5 class="card-title">Postos Aéreos</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-airplane text-success"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $aereo ?? 0 }}</h6>
                    <span class="text-muted small pt-2 ps-1">Unidades</span>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="col-lg-3 col-md-6">
    <div class="card info-card">
        <div class="card-body">
            <h5 class="card-title">Postos Marítimos</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-water text-info"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $maritimo ?? 0 }}</h6>
                    <span class="text-muted small pt-2 ps-1">Unidades</span>
                </div>
            </div>
        </div>
    </div>
</div>

            @endcan
        </div>
    </section>
</main>
@endsection
