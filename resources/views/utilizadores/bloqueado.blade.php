<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilizador Bloqueado</title>
    <!--link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
    <style>
        body {
            background: linear-gradient(135deg, #1d2b64, #f8cdda);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            background: rgba(0,0,0,0.6);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .card h1 {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        .card p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        .btn-custom {
            background: #ff4b5c;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            color: #fff;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }
        .btn-custom:hover {
            background: #ff6b7d;
            transform: scale(1.05);
        }
        .icon {
            font-size: 4rem;
            color: #ff4b5c;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">🔒</div>
        <h1>Utilizador Bloqueado</h1>
        <p>Infelizmente estás <b>Inativo</b> estás temporariamente <strong>bloqueado</strong>.<br>
           Não é possível efetuar nenhuma operação no momento.</p>
        <a href="{{ route('inicio') }}" class="btn btn-custom">Voltar ao Início</a>
    </div>
</body>
</html>
