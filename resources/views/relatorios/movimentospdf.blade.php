<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório Geral PDF</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 14px; 
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }
        .header h1, .header h2, .header h3 {
            margin: 2px 0;
        }
        table {
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333; 
            padding: 8px; 
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('inicio/assets/img/icon/pgf.png') }}" alt="Logotipo">
    <h2>República de Angola</h2>
    <h3>Ministério do Interior</h3>
    <h3>Polícia Guarda Fronteira</h3>
    <p></p>
    <p></P>
    <h1>Relatório Geral</h1>
</div>

 {{--  @if($ano)
        <p><strong>Período:</strong>
           
          @if($ano) Ano: {{ $ano }} @endif
        </p>
    @endif--}}

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Nº Documento</th>
                <th>Idade</th>
                <th>Movimento</th> 
                <th>Data</th>
                <th>Situação</th>
                <th>Posto</th>
            </tr>
        </thead>
        <tbody> 
            @forelse($registroMovimentos as $i => $registro)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $registro->pessoa->nome ?? '---' }}</td>
                    <td>{{ $registro->pessoa->n_doc ?? '---' }}</td>
                    <td>{{ $registro->idade ?? '---' }}</td>
                    <td>{{ $registro->movimento ?? '---' }}</td>
                    <td>{{ \Carbon\Carbon::parse($registro->data)->format('d/m/Y') }}</td>
                    <td>{{ $registro->situacao ?? '---' }}</td>
                    <td>{{ $registro->posto?? '---' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Nenhum dado encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
