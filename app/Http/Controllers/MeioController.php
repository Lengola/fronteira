<?php

// app/Http/Controllers/MeioController.php

namespace App\Http\Controllers;

use App\Models\Meio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class MeioController extends Controller
{
    public function index()
    {
        //$meios = Meio::all();

        $user = Auth::user();

    if ($user->role === 'Operador') {
        $meios = Meio::where('user_id', $user->id)->get();

    } elseif ($user->role === 'Admin') {
        $meios = Meio::where('posto_id', $user->posto_id)->get();

    } else {
        $meios = Meio::all();
    }

        return view('meios.index', compact('meios'));
    }

    public function create()
    {
        return view('meios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required',
            'nome' => 'required|string|max:150',
           
        ]);
        $dados = $request->all();
         $dados['user_id'] = Auth::user()->id;
        $dados['posto_id'] = Auth::user()->posto?->id;
        Meio::create($dados);
        return redirect()->route('meios.index')->with('success', 'Meio cadastrado com sucesso.');
    }

    public function edit(Meio $meio)
    {
        return view('meios.edit', compact('meio'));
    }

    public function update(Request $request, Meio $meio)
    {
        $request->validate([
            'tipo' => 'required',
            'nome' => 'required|string|max:150',
        ]);

        $meio->update($request->all());
        return redirect()->route('meios.index')->with('success', 'Meio atualizado com sucesso.');
    }

    public function destroy(Meio $meio)
    {
        $meio->delete();
        return redirect()->route('meios.index')->with('success', 'Meio removido com sucesso.');
    }
}
