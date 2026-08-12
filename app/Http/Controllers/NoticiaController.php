<?php

// app/Http/Controllers/NoticiaController.php
namespace App\Http\Controllers;

use App\Models\Noticia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticiaController extends Controller
{
    public function index()
    {
        $noticias = Noticia::latest()->where('publicado', true)->paginate(3);
        return view('noticias.index', compact('noticias'));
    }

    public function noticia()
    { 
        //$noticias = Noticia::orderBy('created_at', 'desc')->get();
        //$noticias = Noticia::orderBy('created_at', 'desc')->paginate(10);
        $user = Auth::user();

    if ($user->role === 'Admin') { 
        // Se o usuário for admin, mostra apenas as notícias do seu posto
        $noticias = Noticia::where('posto_id', $user->posto_id)
            ->orderBy('created_at', 'desc')
            ->get();
    } else { 
        // Caso contrário, mostra todas as notícias
        $noticias = Noticia::orderBy('created_at', 'desc')->get();
    }
        return view('noticias.noticia', compact('noticias'));
    }

    public function toggle($id)
{
    $noticia = Noticia::findOrFail($id);
    $noticia->publicado = !$noticia->publicado;
    $noticia->save();

    return redirect()->route('noticias')->with('success', 'Estado de publicação atualizado.');
}


    public function create()
    {
        return view('noticias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'resumo' => 'required',
            'conteudo' => 'required',
            'imagem' => 'image|nullable',
        ]);

        $data = $request->all();
         $dados = $request->all();
         $dados['user_id'] = Auth::user()->id;
        $dados['posto_id'] = Auth::user()->posto?->id;
         $dados['publicado']= true ;

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('noticias', 'public');
        }

        Noticia::create($dados);
        
        return redirect()->route('noticias')->with('success', 'Notícia publicada!');
    }

    public function show(Noticia $noticia)
    {
        return view('noticias.show', compact('noticia'));
    }

    public function edit(Noticia $noticia)
    {
        return view('noticias.edit', compact('noticia'));
    }

    public function update(Request $request, Noticia $noticia)
    {
        $data = $request->all();
        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('noticias', 'public');
        }
        $noticia->update($data);

        return redirect()->route('noticias')->with('success', 'Atualizado com sucesso!');
    }

    public function destroy(Noticia $noticia)
    {
        $noticia->delete();
        return back()->with('success', 'Removida!');
    }
}
