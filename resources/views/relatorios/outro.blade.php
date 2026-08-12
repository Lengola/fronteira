@extends('layouts.admin')
@section('content')

<main id="main" class="main">

<div class="pagetitle">
      <h1>Área de Analises Graficos </h1>
    </div><!-- End Page Title -->


    <section class="section">
      <div class="row">


 <div class="col-lg-6">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Casos Enviados Para Instituições de Direito</h5>

      <!-- Pie Chart -->
      <div id="pieChart" style="min-height: 400px;" class="echart"></div>

      <script>
        document.addEventListener("DOMContentLoaded", () => {
          let data = @json($dados);

          let chartData = data.map(item => ({
            name: item.instituicao,
            value: item.total
          }));

          // calcular total geral
          let total = chartData.reduce((sum, item) => sum + item.value, 0);

          let pieChart = echarts.init(document.querySelector("#pieChart"));
          pieChart.setOption({
            title: {
              text: 'Casos Enviados',
              subtext: 'Total: ' + total,
              left: 'center',
              top: 'top'
            },
            tooltip: {
              trigger: 'item',
              formatter: '{b}: {c} casos ({d}%)'
            },
            legend: {
              orient: 'vertical',
              left: 'left'
            },
            series: [{
              name: 'Instituição',
              type: 'pie',
              radius: '50%', // <-- pizza normal, sem anel
              avoidLabelOverlap: false,
              label: {
                show: true,
                position: 'outside',
                formatter: '{b}: {d}%'
              },
              emphasis: {
                label: {
                  show: true,
                  fontSize: '18',
                  fontWeight: 'bold'
                }
              },
              labelLine: {
                show: true
              },
              data: chartData
            }]
          });
        });
      </script>
      <!-- End Pie Chart -->
    </div>
  </div>
</div>
 
        <div class="col-lg-6">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Ilegais por Gênero</h5>

      <div id="donutChart" style="min-height: 400px;" class="echart"></div>

      <script>
        document.addEventListener("DOMContentLoaded", () => {
          let chart = echarts.init(document.querySelector("#donutChart"));
          chart.setOption({
            title: {
              text: 'Ilegais por Gênero',
              subtext: 'Total: {{ $totalIlegais }}',
              left: 'center'
            },
            tooltip: {
              trigger: 'item',
              formatter: '{b}: {c} ({d}%)'
            },
            legend: {
              orient: 'vertical',
              left: 'left'
            },
            series: [{
              name: 'Ilegais',
              type: 'pie',
              radius: ['40%', '70%'], // donut
              avoidLabelOverlap: false,
              label: {
                show: true,
                position: 'outside',
                formatter: '{b}: {d}%'
              },
              emphasis: {
                label: {
                  show: true,
                  fontSize: '18',
                  fontWeight: 'bold'
                }
              },
              labelLine: {
                show: true
              },
              data: [
                { value: {{ $totalMasculinos }}, name: 'Masculino ({{ $percentMasculino }}%)' },
                { value: {{ $totalFemininos }}, name: 'Feminino ({{ $percentFeminino }}%)' }
              ]
            }]
          });
        });
      </script>
    </div>
  </div>
</div>



<div class="col-lg-6">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">
        Entrada Ilegal por Mês <br>
        <small>Total Geral: {{ $totalGeral }}</small>
      </h5>

      <!-- Bar Chart -->
      <div id="barChart" style="min-height: 400px;" class="echart"></div>

      <script>
        document.addEventListener("DOMContentLoaded", () => {
          var chart = echarts.init(document.querySelector("#barChart"));
          var option = {
            tooltip: {
              trigger: 'axis',
              formatter: function(params) {
                var data = params[0];
                return `${data.axisValue}<br/>
                        Total: ${data.data}<br/>
                        Percentual: {{ json_encode($percentagens) }}[data.dataIndex]%`;
              }
            },
            xAxis: {
              type: 'category',
              data: @json($meses)
            },
            yAxis: {
              type: 'value'
            },
            series: [{
              data: @json($totais),
              type: 'bar',
              label: {
                show: true,
                position: 'top'
              }
            }]
          };
          chart.setOption(option);
        });
      </script>
      <!-- End Bar Chart -->
    </div>
  </div>
</div>


        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Vertical Bar Chart</h5>

              <!-- Vertical Bar Chart -->
              <div id="verticalBarChart" style="min-height: 400px;" class="echart"></div>

              <script>
                document.addEventListener("DOMContentLoaded", () => {
                  echarts.init(document.querySelector("#verticalBarChart")).setOption({
                    title: {
                      text: 'World Population'
                    },
                    tooltip: {
                      trigger: 'axis',
                      axisPointer: {
                        type: 'shadow'
                      }
                    },
                    legend: {},
                    grid: {
                      left: '3%',
                      right: '4%',
                      bottom: '3%',
                      containLabel: true
                    },
                    xAxis: {
                      type: 'value',
                      boundaryGap: [0, 0.01]
                    },
                    yAxis: {
                      type: 'category',
                      data: ['Brazil', 'Indonesia', 'USA', 'India', 'China', 'World']
                    },
                    series: [{
                        name: '2011',
                        type: 'bar',
                        data: [18203, 23489, 29034, 104970, 131744, 630230]
                      },
                      {
                        name: '2012',
                        type: 'bar',
                        data: [19325, 23438, 31000, 121594, 134141, 681807]
                      }
                    ]
                  });
                });
              </script>
              <!-- End Vertical Bar Chart -->

            </div>
          </div>
        </div>

        



        
      </div>
    </section>


</main>

@endsection
