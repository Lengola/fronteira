<?php

namespace App\Http\Controllers;

use App\Models\Posto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Morada;
class PostoController extends Controller
{
    public function index()
    {
        $postos = Posto::latest()->paginate(30);
        return view('postos.index', compact('postos'));
    }
    public function toggleEstado($id)
{
    $posto = Posto::findOrFail($id);
    $posto->estado = $posto->estado === 'Ativo' ? 'Inativo' : 'Ativo';
    $posto->save();

    return redirect()->back()->with('success', 'Estado do posto atualizado com sucesso.');
}


    public function create()
    {
        return view('postos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:150',
            //'localizacao' => 'required|string|max:200',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'tipo' => 'required|in:Rodoviário,Aéreo,Marítimo',
            'estado' => 'required|in:Ativo,Inativo',
            'anotacoes' => 'nullable|string',

            'provincia' => 'nullable|string',
            'municipio' => 'nullable|string',
            'bairro' => 'nullable|string',
            'rua' => 'nullable|string',
            'desc' => 'nullable|string',
        ]);
 $id_morada=null;
        // se informou pais/provincia etc, cadastra a morada
        if($request->filled(['provincia','municipio','bairro'])) {
            $morada = Morada::create([
                'pais' => 'Angola',
                'provincia' => $validated['provincia'],
                'municipio' => $validated['municipio'],
                'bairro' => $validated['bairro'],
                'rua' => $validated['rua'],
                'desc' => $validated['desc_morada'] ?? null,
            ]);
            $id_morada = $morada->id;
        }


        $id_utilizador=Auth::user()->id;
        Posto::create([
            'nome' => $validated['nome'],
           'id_morada' =>  $id_morada,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'tipo' => $validated['tipo'],
            'estado' => $validated['estado'],
            'desc' => $validated['anotacoes'],
             'user_id'=>$userId = $id_utilizador,
        ]);

        return redirect()->route('postos.index')->with('success', 'Posto cadastrado com sucesso!');
    }

    public function show(Posto $posto)
    {
        return view('postos.show', compact('posto'));
    }

    public function mapa()
{//dd('passou');
    $postos = Posto::select('id', 'nome', 'latitude', 'longitude', 'tipo', 'estado')->get();
    return view('postos.mapa', compact('postos'));
}

    public function destroy(Posto $posto)
    {
        $posto->delete();
        return redirect()->route('postos.index')->with('success', 'Posto removido!');
    }

    public function edit(Posto $posto)
{
    return view('postos.edit', compact('posto'));
}

public function update(Request $request, Posto $posto)
{
    $request->validate([
        'nome' => 'required|string|max:100',
        'latitude' => 'required',
        'longitude' => 'required',
        'tipo' => 'required',
        'estado' => 'required',
    ]);

    $posto->update([
        'nome' => $request->nome,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'tipo' => $request->tipo,
        'estado' => $request->estado,
        'localizacao' => $request->localizacao,
        'desc' => $request->anotacoes,
    ]);

    return redirect()->route('postos.index')->with('success', 'Posto atualizado com sucesso!');
}



}
