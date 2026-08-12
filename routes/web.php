<?php

use Illuminate\Support\Facades\Route;
use App\Models\Noticia;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\PostoController;
use App\Http\Controllers\UtilizadorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\RegistroMovimentoController;
use App\Http\Controllers\MeioController;
use App\Http\Controllers\VeiculoController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\WantedController;

//»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»
//Inicio
Route::get('/', function () {
    $noticias = Noticia::latest()->where('publicado', true)->paginate(3);

    return view('_inicio', compact('noticias'));
})->name('inicio');

//depois deve sair
Route::get('test', function () {
    return view('test');
});

Route::get('/noticia/{noticia}', [NoticiaController::class, 'show'])->name('noticias.show1');
//»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»
Route::middleware(['auth', 'verificar.estado', 'acessar-AdminMax'])->group(function () {

     //Posto
        Route::resource('postos', PostoController::class);
        Route::put('/postos/{id}/toggle-estado', [PostoController::class, 'toggleEstado'])->name('postos.toggleEstado');
        Route::get('postos mapa', [PostoController::class, 'mapa'])->name('postos.mapa');
        //_____________________________________________________________________
    //==================|AdminMax|======================

        // Filtro por mês/ano
            Route::get('/relatorios/estatisticas/filtro', [RelatorioController::class, 'estatisticasFiltro'])->name('relatorios.estatisticas.filtro');

            // Exportar PDF
            Route::get('/relatorios/exportar-pdf', [RelatorioController::class, 'exportarPdf'])->name('relatorios.exportar.pdf');
            //exportar_graficoPdf
            Route::get('/relatorios/exportar-graficopdf', [RelatorioController::class, 'exportar_graficoPdf'])->name('relatorios.exportar_grafico');

            Route::get('/relatorio outro',[RelatorioController::class, 'outro'])->name('relatorios.outro');

            Route::get('/relatorios/geral', [RelatorioController::class, 'geral'])->name('relatorios.geral');
            Route::get('/relatorios/estatisticas', [RelatorioController::class, 'estatisticas'])->name('relatorios.estatisticas');

    //===================================================
     Route::put('/utilizador/{id}/toggle-estado', [UtilizadorController::class, 'toggleEstado'])->name('utilizador.toggleEstado');

});

//»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»

Route::middleware(['auth', 'verificar.estado','can:acessar-admin'])->group(function () {

    Route::get('/relatorios/movimentos', [RelatorioController::class, 'movimentos'])->name('relatorios.movimentos');
    //noticia
    Route::resource('noticias', \App\Http\Controllers\NoticiaController::class);
    Route::get('noticias1', [ \App\Http\Controllers\NoticiaController::class, 'noticia'])->name('noticias');
    Route::patch('noticias/{id}/toggle', [NoticiaController::class, 'toggle'])->name('noticias.toggle');
    //------------------------------------------------
    Route::get('/utilizador/pdf/{id}', [RelatorioController::class, 'utilizador_Pdf'])->name('utilizador.exportar.pdf');
    //relatorio periodico pdf
    Route::get('/relatorios/exportar-movimentospdf_p', [RelatorioController::class, 'movimentospdf_p'])->name('relatorios.movimentospdf_p');

     // Utilizador
    //Route::resource('utilizadores', UtilizadorController::class);
    Route::resource('meios', MeioController::class);

});
//»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',  'verificar.estado',
])->group(function () {
    //dashboard Administrador
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    //Utilizador repartir depois

    Route::post('pessoas bi', [UtilizadorController::class,'pesquisarBi'])->name('pessoas.pesquisar-bi');
    Route::post('/perfil/mudar-senha', action: [UtilizadorController::class, 'changePassword'])->name('password.change');

    //repartir depois pdf
    Route::get('/registro_movimentos/{id}/pdf', [RegistroMovimentoController::class, 'gerarPdf'])->name('registro_movimentos.pdf');

    Route::get('utilizadore', [UtilizadorController::class, 'index'])->name('utilizadores.index1');

    //cria todos metodos Movimento excepto destroy
    Route::resource('registro_movimentos', RegistroMovimentoController::class)
    ->except(['destroy']);

    // cria a rota destroy
    Route::delete('registro_movimentos/{registro_movimento}', [RegistroMovimentoController::class, 'destroy'])
    ->middleware(['auth', 'can:acessar-AdminMax'])
    ->name('registro_movimentos.destroy');
//___________________________________________________________


// Rotas CRUD de veículos (via navegador)
Route::resource('veiculos', VeiculoController::class);


    //Utilizadores
Route::resource('utilizadores', UtilizadorController::class)
    ->except(['destroy']); // cria tudo menos o destroy

Route::delete('utilizadores/{utilizador}', [UtilizadorController::class, 'destroy'])
    ->middleware(['auth', 'can:acessar-AdminMax'])
    ->name('utilizadores.destroy');

//«««»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»
//Apis de procurados

Route::prefix('wanted')->group(function () {
    Route::get('/fbi', [WantedController::class, 'fbi'])->name('wanted.fbi');
    Route::get('/cia', [WantedController::class, 'cia'])->name('wanted.cia');
    Route::get('/interpol', [WantedController::class, 'interpol'])->name('wanted.interpol');
});


});



//»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»»
//Rota se email
// Rotas de verificação de email
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard'); // para onde vai depois de verificar
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Link de verificação enviado!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


//-----------------------------------------------------


/**use Illuminate\Support\Facades\Gate;
Route::get('/relatorios', function () {
    if (Gate::denies('acessar-relatorios')) {
        abort(403, 'Você não tem permissão para acessar esta página.');
    }
    return view('relatorios.index');
});
 */
