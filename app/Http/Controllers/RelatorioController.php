<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use App\Models\Posto;

use App\Models\RegistroMovimento;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use Barryvdh\DomPDF\Facade\Pdf; // usa DomPDF
 use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{

    //relatorio
    public function movimentos(Request $request)
{
    $data_inicio = $request->input('data_inicio');
    $data_fim = $request->input('data_fim');

    if (!$data_inicio || !$data_fim) {
        return view('relatorios.movimentos', ['movimentos' => collect()]);
    }

    $user = auth()->user();
    $query = RegistroMovimento::with('pessoa');

    if ($user->role === 'Operador') {
        $query->where('user_id', $user->id);
    } elseif ($user->role === 'Admin') {
        $query->where('posto', $user->posto->nome ?? null);
    }

    $movimentos = $query
        ->whereBetween('data', [$data_inicio, $data_fim])
        ->orderBy('data', 'desc')
        ->get();

    return view('relatorios.movimentos', compact('movimentos'));
}




//-------------------------------------------------
    // Estatísticas gerais
public function geral()
{
    $totalMovimentos   = RegistroMovimento::count(); // Agora usa registro_movimentos
    $totalApreensoes   = Apreensao::count();
    $totalDetencoes    = 0; // Ajuste se tiver tabela
    $totalVistos       = 0; // Ajuste se tiver dados

    

    return view('relatorios.geral', compact(
        'totalMovimentos',
        'totalApreensoes',
        'totalDetencoes',
        'totalVistos'
    ));
}

// Página de estatísticas sem filtro
public function estatisticas(Request $request)
{
    $ano=  $ano = $request->input('ano');

    $movimentosPorMes = $movimentosPorMes ?? [];
$detencoesPorAno = $detencoesPorAno ?? [];

$ano = $ano ?? null;

$ilegais = $ilegais ?? 0;
$ilegaisFeminino = $ilegaisFeminino ?? 0;
$ilegaisMasculino = $ilegaisMasculino ?? 0;
$totalPostos = $totalPostos ?? 0;
$totalUsers = $totalUsers ?? 0;
$totalUsersAtivos = $totalUsersAtivos ?? 0;

$labels = $labels ?? [];
$valores = $valores ?? [];

$series = $series ?? [];
$meses = $meses ?? [];

$proveniencias_p = $proveniencias_p ?? [];
$quantidades_p = $quantidades_p ?? [];

$meses_m1 = $meses_m1 ?? [];
$entradas_m1 = $entradas_m1 ?? [];
$saidas_m1 = $saidas_m1 ?? [];
$estadias_m1 = $estadias_m1 ?? [];

$totalMesAtual_m2 = $totalMesAtual_m2 ?? 0;
$totalAno_m2 = $totalAno_m2 ?? 1; // evitar divisão por zero
$percentagem_m2 = $percentagem_m2 ?? 0;
$mesAtual_m2 = $mesAtual_m2 ?? now()->month;


    return view('relatorios.estatisticas',compact(
        'movimentosPorMes', 
        'detencoesPorAno', 
        'ano',
            'ilegais',
            'ilegaisFeminino',
            'ilegaisMasculino',
            'totalPostos',
            'totalUsers',
            'totalUsersAtivos',
            'ano',
            ////////
             'labels',
            'valores',
    //////////////////
    'series',
    'meses',
    ////////////////////////
    'proveniencias_p', 'quantidades_p',
    ///////////////////////////
        //ano,
        'meses_m1',
        'entradas_m1',
        'saidas_m1',
        'estadias_m1',
    //////////////////////////////
        'totalMesAtual_m2',
        'totalAno_m2',
        'percentagem_m2',
        'mesAtual_m2'));
}

// Página de estatísticas com filtros (ano, mês)
public function estatisticasFiltro(Request $request)
{/*
    $ano = $request->input('ano');
    $mes = $request->input('mes');

    $labelsMeses = [];
    $entradasLegais = [];
    $entradasIlegais = [];
    $saidas = [];

    if ($ano) {
        $query = RegistroMovimento::query()->whereYear('data', $ano);

        if ($mes) {
            $query->whereMonth('data', $mes);
        }

        $dadosPorMes = $query
            ->selectRaw("
                MONTH(data) as mes,
                SUM(CASE WHEN movimento = 'Entrada' AND situacao = 'Legal' THEN 1 ELSE 0 END) as entradas_legais,
                SUM(CASE WHEN movimento = 'Entrada' AND (situacao IS NULL OR situacao != 'Legal') THEN 1 ELSE 0 END) as entradas_ilegais,
                SUM(CASE WHEN movimento = 'Saída' THEN 1 ELSE 0 END) as saidas
            ")
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $mesesNomes = [
            1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
            5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
            9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
        ];

        foreach ($dadosPorMes as $item) {
            $labelsMeses[] = $mesesNomes[(int)$item->mes];
            $entradasLegais[] = $item->entradas_legais;
            $entradasIlegais[] = $item->entradas_ilegais;
            $saidas[] = $item->saidas;
        }*/
            $movimentosPorMes = RegistroMovimento::selectRaw('MONTH(data) as mes, COUNT(*) as total')
        ->groupBy('mes')
        ->orderBy('mes')
        ->get();
    $ano=  $ano = $request->input('ano');
//dd($ano);
    $detencoesPorAno = []; // Se tiver detenção, troque aqui

////////////////////////////////////////// 
$ilegais = RegistroMovimento::whereYear('data', $ano)
            ->where('situacao', 'Ilegal')
            ->count();

        $ilegaisFeminino = RegistroMovimento::whereYear('data', $ano)
            ->where('situacao', 'Ilegal')
            ->whereHas('pessoa', function ($query) {
                $query->where('sexo', 'Feminino');
            })->count();

        $ilegaisMasculino = RegistroMovimento::whereYear('data', $ano)
            ->where('situacao', 'Ilegal')
            ->whereHas('pessoa', function ($query) {
                $query->where('sexo', 'Masculino');
            })->count();

        $totalPostos = Posto::count();
        $totalUsers = User::count();
        $totalUsersAtivos = User::where('estado', 'Ativo')->count();
        ////////////////////////////


             // Ano vindo da URL ou do formulário, senão usa o atual
   // $ano = $request->input('ano', now()->year);

    // Buscar movimentos por instituição apenas do ano especificado
    $dadosInstituicoes = DB::table('registromovimentos')
        ->select('instituicao', DB::raw('count(*) as total'))
        ->whereYear('data', $ano)
        ->groupBy('instituicao')
        ->get();

    // Preparar dados para o gráfico
    $labels = [];
    $valores = [];

    foreach ($dadosInstituicoes as $item) {
        $labels[] = $item->instituicao ?? 'Não Informada';
        $valores[] = $item->total;
    }



        /////////////////////////////////
 $dados = DB::table('registromovimentos')
        ->select(
            DB::raw('posto'),
            DB::raw('MONTH(data) as mes'),
            DB::raw('COUNT(*) as total')
        )
        ->whereYear('data', $ano)
        ->where('situacao', 'ilegal')
        ->groupBy('posto', DB::raw('MONTH(data)'))
        ->orderBy('mes')
        ->get();

    $postos = $dados->pluck('posto')->unique();
    $meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
    $series = [];

    foreach ($postos as $posto) {
        $serie = [];
        for ($i = 1; $i <= 12; $i++) {
            $encontrado = $dados->first(function ($item) use ($posto, $i) {
                return $item->posto === $posto && $item->mes == $i;
            });
            $serie[] = $encontrado ? $encontrado->total : 0;
        }
        $series[] = [
            'name' => $posto,
            'data' => $serie
        ];
    }
        //dd($meses);
        ///////////////////////////////////

// Agrupar por proveniência e contar apenas os movimentos ilegais
    $dados_p = DB::table('registromovimentos')
        ->select('proveniencia', DB::raw('COUNT(*) as total'))
        ->where('situacao', 'ilegal')
        ->whereNotNull('proveniencia')
        ->groupBy('proveniencia')
        ->orderByDesc('total')
        ->get();

    // Separar para gráfico
    $proveniencias_p = $dados_p->pluck('proveniencia');
    $quantidades_p = $dados_p->pluck('total');


//dd($series_p);
        /////////////////////////////////////////////////////////////

    

    $dadosBrutos_m1 = DB::table('registromovimentos')
        ->select(DB::raw('MONTH(data) as mes'), 'movimento', DB::raw('COUNT(*) as total'))
        ->whereYear('data', $ano)
        ->groupBy(DB::raw('MONTH(data)'), 'movimento')
        ->orderBy(DB::raw('MONTH(data)'))
        ->get();

    $entradas_m1 = [];
    $saidas_m1 = [];
    $estadias_m1 = [];
    $meses_m1 = [];

    foreach (range(1, 12) as $mes) {
        $meses_m1[] = Carbon::create()->month($mes)->locale('pt')->translatedFormat('F');

        $entradas_m1[] = $dadosBrutos_m1->where('mes', $mes)->where('movimento', 'Entrada')->pluck('total')->first() ?? 0;
        $saidas_m1[]   = $dadosBrutos_m1->where('mes', $mes)->where('movimento', 'Saída')->pluck('total')->first() ?? 0;
        $estadias_m1[] = $dadosBrutos_m1->where('mes', $mes)->where('movimento', 'Estadia')->pluck('total')->first() ?? 0;
    }

    
        ////////////////////////////////////////////////////////////////

         //$ano_m2 = request()->input('ano', now()->year);
    $mesAtual_m2 = now()->month;

    // Total de movimentos no mês atual
    $totalMesAtual_m2 = DB::table('registromovimentos')
        ->whereYear('data', $ano)
        ->whereMonth('data', $mesAtual_m2)
        ->count();

    // Total de movimentos no ano
    $totalAno_m2 = DB::table('registromovimentos')
        ->whereYear('data', $ano)
        ->count();

    // Percentagem
    $percentagem_m2 = $totalAno_m2 > 0 ? round(($totalMesAtual_m2 / $totalAno_m2) * 100, 2) : 0;

        /////////////////////////////////////////////////////
    return view('relatorios.estatisticas', compact(
        'movimentosPorMes', 
        'detencoesPorAno', 
        'ano',
            'ilegais',
            'ilegaisFeminino',
            'ilegaisMasculino',
            'totalPostos',
            'totalUsers',
            'totalUsersAtivos',
            'ano',
            ////////
             'labels',
            'valores',
    //////////////////
    'series',
    'meses',
    ////////////////////////
    'proveniencias_p', 'quantidades_p',
    ///////////////////////////
        //ano,
        'meses_m1',
        'entradas_m1',
        'saidas_m1',
        'estadias_m1',
    //////////////////////////////
        'totalMesAtual_m2',
        'totalAno_m2',
        'percentagem_m2',
        'mesAtual_m2'
        //'ano'
));
    }

    


// Exporta os dados filtrados em PDF
public function exportarPdf(Request $request)
{ 
    $ano = $request->input('ano');
 
    // Verifica se o ano foi informado
    if ($ano) {
        $registroMovimentos = RegistroMovimento::whereYear('data', $ano)->get();
    } else {
        $registroMovimentos = collect(); // retorna vazio
    }

    $pdf = Pdf::loadView('relatorios.pdf', compact('registroMovimentos', 'ano'));

    return $pdf->stream('relatorio_movimentos.pdf');
}

 //relatorio pdf periodo
    public function movimentospdf_p(Request $request)
{
    $data_inicio = $request->input('data_inicio');
    $data_fim = $request->input('data_fim');

    if (!$data_inicio || !$data_fim) {
        return view('relatorios.movimentos', ['registroMovimentos' => collect()]);
    }

    $user = auth()->user();
    $query = RegistroMovimento::with('pessoa');

    if ($user->role === 'Operador') {
        $query->where('user_id', $user->id);
    } elseif ($user->role === 'Admin') {
        $query->where('posto', $user->posto->nome ?? null);
    }

    $registroMovimentos = $query
        ->whereBetween('data', [$data_inicio, $data_fim])
        ->orderBy('data', 'desc')
        ->get();


    $pdf = Pdf::loadView('relatorios.movimentospdf', compact('registroMovimentos'));

    return $pdf->stream('relatorio_movimentos.pdf');
}

////////////

//exportar_utilizador_Pdf exportar_utilizador_Pdf

 public function utilizador_Pdf($id) 
{
    $user = User::findOrFail($id);

    $nomeArquivo = 'utilizador_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $user->nome) . '.pdf';

    $pdf = Pdf::loadView('relatorios.usuariopdf', [
        'user' => $user
    ]);

    return $pdf->stream($nomeArquivo);
}




// Exporta os dados grafico em PDF
public function exportar_graficoPdf(Request $request)
{ 
    $ano = $request->input('ano');
 
    $movimentosPorMes = RegistroMovimento::selectRaw('MONTH(data) as mes, COUNT(*) as total')
        ->groupBy('mes')
        ->orderBy('mes')
        ->get();
    $ano=  $ano = $request->input('ano');
//dd($ano);
    $detencoesPorAno = []; // Se tiver detenção, troque aqui

////////////////////////////////////////// 
$ilegais = RegistroMovimento::whereYear('data', $ano)
            ->where('situacao', 'Ilegal')
            ->count();

        $ilegaisFeminino = RegistroMovimento::whereYear('data', $ano)
            ->where('situacao', 'Ilegal')
            ->whereHas('pessoa', function ($query) {
                $query->where('sexo', 'Feminino');
            })->count();

        $ilegaisMasculino = RegistroMovimento::whereYear('data', $ano)
            ->where('situacao', 'Ilegal')
            ->whereHas('pessoa', function ($query) {
                $query->where('sexo', 'Masculino');
            })->count();

        $totalPostos = Posto::count();
        $totalUsers = User::count();
        $totalUsersAtivos = User::where('estado', 'Ativo')->count();
        ////////////////////////////


             // Ano vindo da URL ou do formulário, senão usa o atual
   // $ano = $request->input('ano', now()->year);

    // Buscar movimentos por instituição apenas do ano especificado
    $dadosInstituicoes = DB::table('registromovimentos')
        ->select('instituicao', DB::raw('count(*) as total'))
        ->whereYear('data', $ano)
        ->groupBy('instituicao')
        ->get();

    // Preparar dados para o gráfico
    $labels = [];
    $valores = [];

    foreach ($dadosInstituicoes as $item) {
        $labels[] = $item->instituicao ?? 'Não Informada';
        $valores[] = $item->total;
    }



        /////////////////////////////////
 $dados = DB::table('registromovimentos')
        ->select(
            DB::raw('posto'),
            DB::raw('MONTH(data) as mes'),
            DB::raw('COUNT(*) as total')
        )
        ->whereYear('data', $ano)
        ->where('situacao', 'ilegal')
        ->groupBy('posto', DB::raw('MONTH(data)'))
        ->orderBy('mes')
        ->get();

    $postos = $dados->pluck('posto')->unique();
    $meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
    $series = [];

    foreach ($postos as $posto) {
        $serie = [];
        for ($i = 1; $i <= 12; $i++) {
            $encontrado = $dados->first(function ($item) use ($posto, $i) {
                return $item->posto === $posto && $item->mes == $i;
            });
            $serie[] = $encontrado ? $encontrado->total : 0;
        }
        $series[] = [
            'name' => $posto,
            'data' => $serie
        ];
    }
        //dd($meses);
        ///////////////////////////////////

// Agrupar por proveniência e contar apenas os movimentos ilegais
    $dados_p = DB::table('registromovimentos')
        ->select('proveniencia', DB::raw('COUNT(*) as total'))
        ->where('situacao', 'ilegal')
        ->whereNotNull('proveniencia')
        ->groupBy('proveniencia')
        ->orderByDesc('total')
        ->get();

    // Separar para gráfico
    $proveniencias_p = $dados_p->pluck('proveniencia');
    $quantidades_p = $dados_p->pluck('total');


//dd($series_p);
        /////////////////////////////////////////////////////////////

    

    $dadosBrutos_m1 = DB::table('registromovimentos')
        ->select(DB::raw('MONTH(data) as mes'), 'movimento', DB::raw('COUNT(*) as total'))
        ->whereYear('data', $ano)
        ->groupBy(DB::raw('MONTH(data)'), 'movimento')
        ->orderBy(DB::raw('MONTH(data)'))
        ->get();

    $entradas_m1 = [];
    $saidas_m1 = [];
    $estadias_m1 = [];
    $meses_m1 = [];

    foreach (range(1, 12) as $mes) {
        $meses_m1[] = Carbon::create()->month($mes)->locale('pt')->translatedFormat('F');

        $entradas_m1[] = $dadosBrutos_m1->where('mes', $mes)->where('movimento', 'Entrada')->pluck('total')->first() ?? 0;
        $saidas_m1[]   = $dadosBrutos_m1->where('mes', $mes)->where('movimento', 'Saída')->pluck('total')->first() ?? 0;
        $estadias_m1[] = $dadosBrutos_m1->where('mes', $mes)->where('movimento', 'Estadia')->pluck('total')->first() ?? 0;
    }

    
        ////////////////////////////////////////////////////////////////

         //$ano_m2 = request()->input('ano', now()->year);
    $mesAtual_m2 = now()->month;

    // Total de movimentos no mês atual
    $totalMesAtual_m2 = DB::table('registromovimentos')
        ->whereYear('data', $ano)
        ->whereMonth('data', $mesAtual_m2)
        ->count();

    // Total de movimentos no ano
    $totalAno_m2 = DB::table('registromovimentos')
        ->whereYear('data', $ano)
        ->count();

    // Percentagem
    $percentagem_m2 = $totalAno_m2 > 0 ? round(($totalMesAtual_m2 / $totalAno_m2) * 100, 2) : 0;

        /////////////////////////////////////////////////////

    $pdf = Pdf::loadView('relatorios.grafico', compact(
         'movimentosPorMes', 
        'detencoesPorAno', 
        'ano',
            'ilegais',
            'ilegaisFeminino',
            'ilegaisMasculino',
            'totalPostos',
            'totalUsers',
            'totalUsersAtivos',
            'ano',
            ////////
             'labels',
            'valores',
    //////////////////
    'series',
    'meses',
    ////////////////////////
    'proveniencias_p', 'quantidades_p',
    ///////////////////////////
        //ano,
        'meses_m1',
        'entradas_m1',
        'saidas_m1',
        'estadias_m1',
    //////////////////////////////
        'totalMesAtual_m2',
        'totalAno_m2',
        'percentagem_m2',
        'mesAtual_m2'
        //'ano'
));
    return $pdf->stream('relatorio_grafico.pdf');
}

 
public function outro()
{
    $dados = DB::table('medidas')
                ->select('instituicao', DB::raw('count(*) as total'))
                ->groupBy('instituicao')
                ->get();

    //-----------------------------------------------------------
    $dados1 = RegistroMovimento::selectRaw('MONTH(data) as mes, COUNT(*) as total')
        ->where('movimento', 'Entrada')
        ->where('situacao', 'Ilegal')
        ->groupBy('mes')
        ->orderBy('mes')
        ->get();

    $meses = [];
    $totais = [];
    $percentagens = [];
    $totalGeral = $dados1->sum('total');

    foreach ($dados1 as $dado) {
        $mesNome = date("M", mktime(0, 0, 0, $dado->mes, 1)); // Jan, Feb, Mar...
        $meses[] = $mesNome;
        $totais[] = $dado->total;

        $percentagem = $totalGeral > 0 ? round(($dado->total / $totalGeral) * 100, 1) : 0;
        $percentagens[] = $percentagem;
    }

    //------------------------------------------------------
    $totalIlegais = RegistroMovimento::where('situacao', 'Ilegal')->count();

    $totalMasculinos = RegistroMovimento::where('situacao', 'Ilegal')
                                ->whereHas('pessoa', function($query) {
                                    $query->where('sexo', 'Masculino');
                                })->count();

    $totalFemininos = RegistroMovimento::where('situacao', 'Ilegal')
                                ->whereHas('pessoa', function($query) {
                                    $query->where('sexo', 'Feminino');
                                })->count();

    $percentMasculino = $totalIlegais > 0 ? round(($totalMasculinos / $totalIlegais) * 100, 1) : 0;
    $percentFeminino = $totalIlegais > 0 ? round(($totalFemininos / $totalIlegais) * 100, 1) : 0;

    //---------------------------------------------------------------
    return view('relatorios.outro', compact(
        'dados',
        'meses',
        'totais',
        'percentagens',
        'totalGeral',
        'totalIlegais',
        'totalMasculinos',
        'totalFemininos',
        'percentMasculino',
        'percentFeminino'
    ));
}

}
