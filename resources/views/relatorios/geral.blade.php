@extends('layouts.admin')
@section('content')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Relatório Geral</h1>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-4">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Total de Movimentos</h5>
                        <h3>{{ $totalMovimentos }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Total de Apreensões</h5>
                        <h3>{{ $totalApreensoes }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Total de Detenções</h5>
                        <h3>{{ $totalDetencoes }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Total de Vistos Emitidos</h5>
                        <h3>{{ $totalVistos }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@endsection
