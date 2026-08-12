<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\Movimento;
//use App\Models\Apreensao;
//use App\Models\Detencao;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\RegistroMovimento;
use App\Models\Posto;
class DashboardController extends Controller
{
    public function index()
    {

        if(Auth::user()->posto->estado =='Inativo'){// depois criar Middleware|
           return view('postos.bloqueado');
        }
        if(Auth::user()->estado =='Inativo'){// depois criar Middleware|
           return view('utilizadores.bloqueado');
        }
         // Total de utilizadores
        $totalUsers = User::count();

        // Movimentos ilegais (considerando que 'situacao' = 'Ilegal')
        $ilegais = Registromovimento::where('situacao', 'Ilegal')->count();

        // Contagem de cada tipo
    $rodoviario = Posto::where('tipo', 'Rodoviário')->count();
    $aereo = Posto::where('tipo', 'Aéreo')->count();
    $maritimo = Posto::where('tipo', 'Marítimo')->count();


        if (Auth::user()->role !== 'Admin' && Auth::user()->role !== 'AdminMax' ) {
            return redirect()->route('registro_movimentos.create', compact('totalUsers', 'ilegais','rodoviario', 'aereo', 'maritimo'));
        } else {


        return view('dashboard', compact('totalUsers', 'ilegais','rodoviario', 'aereo', 'maritimo'));
    }
    }
}
