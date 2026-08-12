@extends('layouts.admin')

@section('content') 
<style>
  body, .main {
    background-color: #1e1e2f;
    font-family: 'Segoe UI', sans-serif;
    color: #e0e0e0;
  }

  .kpi-card {
    background: linear-gradient(145deg, #2a2a3d, #1a1a2b);
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 0 6px rgba(0,0,0,0.5);
    text-align: center;
  }

  .kpi-title {
    font-size: 0.75rem;
    color: #aaa;
  }

  .kpi-value {
    font-size: 1.2rem;
    font-weight: bold;
    color: #ffffff;
  }

  .kpi-change {
    font-size: 0.6rem;
    color: #28a745;
  }

  .kpi-negative {
    color: #dc3545;
  }

  .section-title {
    font-weight: 600;
    margin-bottom: 6px;
    font-size: 0.85rem;
    color: #cfcfcf;
  }

  .card-box {
    background: linear-gradient(145deg, #2a2a3d, #1a1a2b);
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 0 6px rgba(0,0,0,0.5);
    height: 100%;
  }

  canvas, #networkChart, #gaugeChart {
    height: 285px !important;
  }
</style>
<main id="main" class="main">
<div class="container-fluid py-3">
{{--  --}}
 <!-- Filtro --> 

<div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">📊 Analise de dados - {{ $ano }}</h6>
                </div>
</div>

        <form class="row mb-4" method="GET" action="{{ route('relatorios.estatisticas.filtro') }}">
            <div class="col-md-3">
                <select name="ano" class="form-select">
                    <option value="">Selecione o Ano</option>
                    @for($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ request('ano') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-funnel"></i> Filtrar
                </button>
            </div>
        </form>

        <div class="mb-3">
            <a href="{{ route('relatorios.exportar.pdf', ['ano' => request('ano')]) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
            </a>
        </div>
        {{--<!-- ver depois-->
                <div class="mb-3">
            <a href="{{ route('relatorios.exportar_grafico', ['ano' => request('ano')]) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Exportar grafico
            </a>
        </div>-->--}}


 @if(!$ano)
            <div class="alert alert-warning">
                ⚠️ Por favor, selecione um <strong>ano</strong> para visualizar o gráfico.
            </div>
  @else

{{--------------------------------------------------}}    

  <!-- Top KPIs -->
  <div class="row g-2 mb-3"> 
    @foreach([
      ['Totais Ilegais', $ilegais, '+4%'],
      ['Postos', $totalPostos, '+3%'],
      ['Total de Utilizadores do sistema', $totalUsers, '+34%'],
      ['Total de Ilegais Masculinos', $ilegaisMasculino, '-12%'],
      ['Total de Ilegais Femeninos', $ilegaisFeminino, '+34%'],
      ['Utilizadores Ativos no sistema', $totalUsersAtivos, '+34%']
    ] as [$title, $value, $change])
      <div class="col-6 col-sm-4 col-lg-2">
        <div class="kpi-card">
          <div class="kpi-title">{{ $title }}</div>
          <div class="kpi-value">{{ $value }}</div>
          <div class="kpi-change {{ Str::startsWith($change, '-') ? 'kpi-negative' : '' }}">{{ $change }}</div>
        </div>
      </div>
    @endforeach
  </div>


  <!-- Graphs -->
  <div class="row g-2">
    <div class="col-lg-8">
      <div class="card-box">
        <div class="section-title">Network Activities</div>
        <div id="networkChart"></div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card-box">
        <div class="section-title">Proveniências com Movimentos Ilegais</div>
  <!-- Vertical Bar Chart-->
   <div id="areaChart" style="color:black"></div>

      </div>
    </div>

    <div class="col-sm-6 col-lg-4">
      <div class="card-box">
        <div class="section-title">Tendência Mensal dos Tipos de Movimentos</div>
         <!-- Column Chart -->
              <div id="columnChart" style="color:black"></div>
      </div>
    </div>

    <div class="col-sm-6 col-lg-4">
      <div class="card-box ">
        <div class="section-title">Postos</div>


        <div id="pieChart"></div>

      </div>
    </div>

    <div class="col-sm-6 col-lg-4">
      <div class="card-box">
        <div class="section-title">Atividade do Mês Atual( Movimentos)</div>
        <div id="gaugeChart"></div>
      </div>
    </div>
  </div>
</div>

</main>
<!-- Chart Libraries -->
<script src="{{ asset('assets/vendor/chart.js/chart.min.js') }}"></script>
<script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>


<script>
///posto
  
  const series = @json($series);
  const categories = @json($meses);

  new ApexCharts(document.querySelector("#networkChart"), {
    chart: { 
      type: 'area', 
      height: 300, 
      background: 'transparent' 
    },
    dataLabels: { enabled: false },
    theme: { mode: 'dark' },
    stroke: { curve: 'smooth' },
    series: series,
    xaxis: { 
      categories: categories,
      labels: { style: { colors: '#ccc' } }
    },
    tooltip: {
      x: { show: true },
      y: {
        formatter: function (val) {
          return val + " casos";
        }
      }
    },
    legend: { labels: { colors: '#ccc' } }
  }).render();
//end posto



document.addEventListener("DOMContentLoaded", () => {
    const series = {
        dataSeriesProveniencia: {
            values: {!! json_encode($quantidades_p) !!},
            labels: {!! json_encode($proveniencias_p) !!}
        }
    };

    new ApexCharts(document.querySelector("#areaChart"), {
        series: [{
            name: "Movimentos Ilegais",
            data: series.dataSeriesProveniencia.values
        }],
        chart: {
            type: 'area',
            height: 350,
            zoom: {
                enabled: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth'
        },
        subtitle: {
            text: 'Proveniências com Movimentos Ilegais',
            align: 'left'
        },
        labels: series.dataSeriesProveniencia.labels,
        xaxis: {
            type: 'category',
            labels: {
                rotate: -45,
                style: { fontSize: '12px' }
            }
        },
        yaxis: {
            title: {
                text: 'Quantidade'
            }
        },
        legend: {
            horizontalAlign: 'left'
        }
    }).render();
});
////


  document.addEventListener("DOMContentLoaded", () => {
    const meses_m1 = @json($meses_m1);
    const entradas_m1 = @json($entradas_m1);
    const saidas_m1 = @json($saidas_m1);
    const estadias_m1 = @json($estadias_m1);
    const ano_m1 = @json($ano);

    new ApexCharts(document.querySelector("#columnChart"), {
      series: [{
        name: 'Entradas',
        data: entradas_m1
      }, {
        name: 'Saídas',
        data: saidas_m1
      }, {
        name: 'Estadias',
        data: estadias_m1
      }],
      chart: {
        type: 'bar',
        height: 350,
        background: 'transparent'
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: '55%',
          endingShape: 'rounded'
        },
      },
      dataLabels: {
        enabled: false
      },
      theme: {
        mode: 'dark'
      },
      stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
      },
      xaxis: {
        categories: meses_m1,
        labels: { style: { colors: '#ccc' } },
        title: {
          text: `Movimentos por mês - ${ano_m1}`,
          style: { color: '#aaa' }
        }
      },
      yaxis: {
        title: {
          text: 'Quantidade de Movimentos'
        }
      },
      fill: {
        opacity: 1
      },
      tooltip: {
        y: {
          formatter: function(val) {
            return val + " movimentos";
          }
        }
      },
      legend: {
        labels: { colors: '#ccc' },
        position: 'top'
      }
    }).render();
  });
              //<!-- End Column Chart -->
///posto
               
  document.addEventListener("DOMContentLoaded", () => {
    new ApexCharts(document.querySelector("#pieChart"), {
      series: {!! json_encode($valores) !!},
      chart: {
        height: 350,
        type: 'pie',
        toolbar: {
          show: true
        }
      },
      labels: {!! json_encode($labels) !!},
      legend: {
        position: 'bottom',
        labels: {
          colors: '#ccc' // para tema escuro, se necessário
        }
      },
      responsive: [{
        breakpoint: 480,
        options: {
          chart: {
            width: 300
          },
          legend: {
            position: 'bottom'
          }
        }
      }]
    }).render();
  });

//End Posto chart

              // End Pie Chart -->

  // Gauge Chart - ECharts
/* Objetivo:
Mostrar um gráfico do tipo "gauge" (medidor) que representa a percentagem de movimentos registrados no mês atual em relação ao total de movimentos do ano.*/
  const percentagem_m2 = {{ $percentagem_m2 }};
  const nomeMes_m2 = "{{ \Carbon\Carbon::create()->month($mesAtual_m2)->locale('pt')->isoFormat('MMMM') }}";

  const gauge = echarts.init(document.getElementById('gaugeChart'), 'dark');

  gauge.setOption({
    series: [{
      type: 'gauge',
      progress: { show: true, width: 10 },
      axisLine: { lineStyle: { width: 10 } },
      axisTick: { show: false },
      splitLine: { show: false },
      axisLabel: { show: false },
      pointer: { show: false },
      title: { offsetCenter: [0, '70%'], color: '#ccc' },
      detail: { 
        valueAnimation: true, 
        formatter: '{value}%', 
        fontSize: 16, 
        color: '#fff' 
      },
      data: [{
        value: percentagem_m2,
        name: nomeMes_m2
      }]
    }]
  });

</script>
 @endif

@endsection
