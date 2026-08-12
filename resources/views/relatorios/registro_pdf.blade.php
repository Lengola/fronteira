<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Ficha Individual de Movimento</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 30px;
            font-size: 11px;
            color: #222;
            background: #fff;
        }

         .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header img {
    width: 80px;
    height: 80px; /* altura fixa para forçar tamanho uniforme */
    object-fit: contain; /* ou 'cover', dependendo do resultado desejado */
    margin-bottom: 10px;
    display: block;
}

        .header h1, .header h2, .header h3 {
            margin: 2px 0;
        }

        

        .content {
            display: flex;
            flex-direction: row;
            gap: 20px;
        }

       .photo {
    width: 30%;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 120px;
}

.photo img {
    width: 100px;
    height: 120px;
    object-fit: cover;
    border-radius: 5px;
    background-color: #eee; /* fundo padrão caso falhe o carregamento */
    border: 1px solid #ccc;
    display: block;
}


        .details {
            width: 75%;
            display: flex;
            flex-wrap: wrap;
        }

       

        .section-title {
            font-weight: bold;
            font-size: 13px;
            margin: 10px 0 5px;
            border-bottom: 1px solid #ccc;
        }

        .item {
            margin-bottom: 4px;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            width: 90px;
        }

        .footer {
            margin-top: 40px;
            font-size: 10px;
            text-align: center;
            color: #888;
        }

         .column1 {
            width: 33.33%;
            margin: -120px 10px 20px 150;
            box-sizing: border-box;
        }

        .column2 {
            width: 33.33%;
            margin: 5 10px 100px 150;
            box-sizing: border-box;
        }
         .column3 {
            width: 33.33%;
            margin: -190 10px 10px 0;
            box-sizing: border-box;
        }

        .column4 {
            width: 33.33%; 
            margin: -160 10px 140px 150; 
            box-sizing: border-box;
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
    


        <h2>🧾 Ficha Individual de Movimento</h2>
    </div>

    <div class="content">
        {{-- Foto à esquerda --}}
        <div class="photo">
            @if($registro->image && Storage::disk('public')->exists($registro->image))
                <img src="{{ public_path('storage/' . $registro->image) }}" alt="Foto">
            @else
                <img src="{{ public_path('img/default_user.png') }}" alt="Sem imagem">
            @endif
        </div>

        {{-- Dados divididos em 3 colunas --}}
        <div class="details">
            {{-- Coluna 1 --}}
            <div class="column1">
                <div class="section-title">👤 Dados Pessoais</div>
                <div class="item"><span class="label">Nome:</span> {{ $registro->pessoa->nome }}</div>
                <div class="item"><span class="label">Sexo:</span> {{ $registro->pessoa->sexo }}</div>
                <div class="item"><span class="label">Idade:</span> {{ $registro->idade }}</div>
                <div class="item"><span class="label">Profissão:</span> {{ $registro->pessoa->profissao }}</div>
                <div class="item"><span class="label">Nacionalidade:</span> {{ $registro->pessoa->nacionalidade }}</div>
                <div class="item"><span class="label">Doc.:</span> {{ $registro->pessoa->tipo_doc }}</div>
                <div class="item"><span class="label">Nº:</span> {{ $registro->pessoa->n_doc }}</div>
            </div>

            {{-- Coluna 2 --}}
            <div class="column2">
                <div class="section-title">📍 Morada</div>
                @if($registro->pessoa->morada)
                    <div class="item"><span class="label">País:</span> {{ $registro->pessoa->morada->pais }}</div>
                    <div class="item"><span class="label">Província:</span> {{ $registro->pessoa->morada->provincia }}</div>
                    <div class="item"><span class="label">Município:</span> {{ $registro->pessoa->morada->municipio }}</div>
                    <div class="item"><span class="label">Bairro:</span> {{ $registro->pessoa->morada->bairro }}</div>
                    <div class="item"><span class="label">Rua:</span> {{ $registro->pessoa->morada->rua }}</div>
                @else
                    <div class="item">Morada não cadastrada.</div>
                @endif

            </div>

            {{-- Coluna 3 --}}
            <div class="column3">
                <div class="section-title">🚶 Movimento</div>
                <div class="item"><span class="label">Data:</span> {{ $registro->data->format('d/m/Y') }}</div>
                <div class="item"><span class="label">Movimento:</span> {{ $registro->movimento }}</div>
                <div class="item"><span class="label">Situação:</span> {{ $registro->situacao }}</div>
                <div class="item"><span class="label">Entrada:</span> {{ $registro->local_entrada }}</div>
                <div class="item"><span class="label">Instituição:</span> {{ $registro->instituicao }}</div>
                <div class="item"><span class="label">Proveniência:</span> {{ $registro->proveniencia }}</div>
                <div class="item"><span class="label">Transporte:</span> {{ $registro->meio_transporte }}</div>
                
                {{-- ----------- --}}
                @php
    // Decodifica o JSON das mercadorias
    $mercadorias = is_array($registro->mercadorias)
        ? $registro->mercadorias
        : json_decode($registro->mercadorias, true);

    $totalQuantidade = 0;
    $totalAvaliacao = 0;

    if (is_array($mercadorias)) {
        foreach ($mercadorias as $m) {
            $quantidade = (int) ($m['quantidade'] ?? 0);
            $avaliacao = (float) ($m['avaliacao'] ?? 0);

            $totalQuantidade += $quantidade;
            $totalAvaliacao += $avaliacao;
        }
    }
@endphp

<div class="mb-3">
    <h5 class="section-title">📦 Mercadorias</h5>
    <p><strong>Total de Quantidade:</strong> {{ $totalQuantidade }}</p>
    <p><strong>Total de Avaliação:</strong> {{ number_format($totalAvaliacao, 2, ',', '.') }}</p>
</div>


                {{-- ------- --}}
                <div class="item"><span class="label">Acompanhado:</span> {{ $registro->acompanhado ? 'Sim' : 'Não' }}</div>
                <div class="item">
                
                 
                
                {{------}}
               @php
    $acompanhantes = is_array($registro->acompanhantes)
        ? $registro->acompanhantes
        : json_decode($registro->acompanhantes, true);

    $totalCriancas = 0;
    $totalAdultos = 0;
@endphp

@if(is_array($acompanhantes))
    @foreach($acompanhantes as $a)
        @php
            $quantidade = (int) ($a['quantidade'] ?? 0);
            if (!empty($a['crianca']) && $a['crianca']) {
                $totalCriancas += $quantidade;
            } else {
                $totalAdultos += $quantidade;
            }
        @endphp
    @endforeach
@endif

                    <div class="mb-3">
                        <h5 class="section-title">👪 Acompanhantes</h5>
                        <p><strong>Total de Crianças:</strong> {{ $totalCriancas }}</p>
                        <p><strong>Total de Adultos:</strong> {{ $totalAdultos }}</p>
                    </div>
          
                 {{-----}}
                
                </div>
                <div class="item"><span class="label">Outras Info.:</span> {{ $registro->outras_informacao }}</div>
            </div>

            

        </div>                                                                                                 
        <div class="column4">
                    <div class="section-title">👮 Registrado por</div>
                        <div class="item"><span class="label">Utilizador:</span> {{ $registro->user->pessoa->nome ?? 'Desconhecido' }} | <strong>NIP:</strong> {{  $registro->user->nip ?? 'Desconhecido' }}</div>
                        <div class="item"><span class="label">Posto:</span> {{ $registro->posto ?? 'Não informado' }}</div>
                    </div>
        </div>
    </div>

    {{-- Rodapé --}}
    <div class="footer">
        Documento gerado automaticamente. Sistema de Gestão de Fronteiras - {{ date('Y') }}
    </div>
</body>
</html>
