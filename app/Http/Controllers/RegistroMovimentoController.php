<?php

// app/Http/Controllers/RegistroMovimentoController.php

namespace App\Http\Controllers;

use App\Models\Pessoa;
use Illuminate\Support\Facades\Storage;
use App\Models\RegistroMovimento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Morada;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class RegistroMovimentoController extends Controller
{



    public function index()
    {
        //$registros = RegistroMovimento::with('pessoa')->latest()->paginate(10);

        $user = Auth::user();

    if ($user->role === 'Operador') {
        // Operador vê apenas os registros que ele criou
        $registros = RegistroMovimento::with('pessoa')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

    } elseif ($user->role === 'Admin') {
        // Admin vê apenas os registros do seu posto
        $registros = RegistroMovimento::with('pessoa')
            ->where('posto', $user->posto->nome)
            ->latest()
            ->paginate(10);

    } else {
        // Outros papéis (ex: superadmin) veem todos os registros
        $registros = RegistroMovimento::with('pessoa')
            ->latest()
            ->paginate(10);
    }


        return view('registromovimentos.index', compact('registros'));
    }

    public function show($id)
{
    $registro = RegistroMovimento::with([
        'pessoa.morada',
        'user.posto'
    ])->findOrFail($id);

    return view('registromovimentos.show', compact('registro'));
}


    public function create()
    {
         $pessoa = new Pessoa(); // ou null se preferir
        return view('registromovimentos.create', compact('pessoa'));
    }



public function destroy($id)
{
    $registro = RegistroMovimento::findOrFail($id);

    try {
        // Se desejar, também pode remover a imagem associada:
        if ($registro->image && Storage::disk('public')->exists($registro->image)) {
            Storage::disk('public')->delete($registro->image);
        }

        $registro->delete();

        return redirect()->route('registro_movimentos.index')->with('success', 'Registro eliminado com sucesso!');
    } catch (\Throwable $e) {
        \Log::error('Erro ao eliminar registro: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Erro ao eliminar o registro.');
    }
}


public function store(Request $request)
{
    try { //dd(Auth::user()->posto->nome);
        //Auth::user()->posto?->nome
        $id_utilizador = Auth::user()->id;

        DB::beginTransaction();

        // Validação
        $validatedPessoa = $request->validate([
            'nome'           => 'nullable|string|max:150',
            'n_doc'          => 'nullable|string|max:50',
            'document_type'  => 'nullable|string|max:50',
            'pai'           => 'nullable|string|max:150',
            'mae'           => 'nullable|string|max:150',
            'genero'         => 'nullable|in:Masculino,Feminino',
            'idade'          => 'nullable|integer|min:0|max:120',
            'nacionalidade'  => 'nullable|string|max:100',
            'profissao'      => 'nullable|string|max:100',
            'descricao_do_meio' => 'nullable|string|max:255',
        ]);

        $moradaData = $request->validate([
            'pais'       => 'nullable|string|max:100',
            'provincia'  => 'nullable|string|max:100',
            'municipio'  => 'nullable|string|max:100',
            'bairro'     => 'nullable|string|max:100',
            'rua'        => 'nullable|string|max:150',
            'desc_morada'=> 'nullable|string',
        ]);

        // Criar morada
        $id_morada = null;
        if (array_filter($moradaData)) {
            $morada = Morada::create([
                'pais' => $moradaData['pais'] ?? null,
                'provincia' => $moradaData['provincia'] ?? null,
                'municipio' => $moradaData['municipio'] ?? null,
                'bairro' => $moradaData['bairro'] ?? null,
                'rua' => $moradaData['rua'] ?? null,
                'desc' => $moradaData['desc_morada'] ?? null,
            ]);
            $id_morada = $morada->id;
        }

        // Imagem
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('img_movimento', 'public');
        }

        // Verificar se a pessoa já existe pelo n_doc
        $pessoa = Pessoa::whereRaw('LOWER(n_doc) = ?', [strtolower($request->n_doc)])->first();

        if ($pessoa) {
            // Atualiza apenas os campos enviados (não sobrescreve nulos)
            $pessoa->fill(array_filter([
                'nome' => $validatedPessoa['nome'] ?? null,
                'tipo_doc' => $validatedPessoa['document_type'] ?? null,
                'sexo' => $validatedPessoa['genero'] ?? null,
                'data_nascimento' => isset($validatedPessoa['idade']) ? now()->subYears($validatedPessoa['idade'])->format('Y-m-d') : null,
                'nacionalidade' => $validatedPessoa['nacionalidade'] ?? null,
                'profissao' => $validatedPessoa['profissao'] ?? null,
                'id_morada' => $id_morada ?? $pessoa->id_morada,
                'desc' => $validatedPessoa['descricao_do_meio'] ?? $pessoa->desc,
                'foto' => $path?? $pessoa->foto,

            ]));
            $pessoa->save();
        } else {
            $pessoa = Pessoa::create([
                'nome' => $validatedPessoa['nome'],
                'n_doc' => $validatedPessoa['n_doc'] ?? null,
                'tipo_doc' => $validatedPessoa['document_type'] ?? null,
                'sexo' => $validatedPessoa['genero'],
                'data_nascimento' => isset($validatedPessoa['idade']) ? now()->subYears($validatedPessoa['idade'])->format('Y-m-d') : null,
                'nacionalidade' => $validatedPessoa['nacionalidade'] ?? null,
                'profissao' => $validatedPessoa['profissao'] ?? null,
                'id_morada' => $id_morada,
                'desc' => $validatedPessoa['descricao_do_meio'] ?? 'não',
                'foto' => $path,
                 'pai'              => $request->pai,
                 'mae'              => $request->mae,
            ]);
        }

        // Prepara dados para o registro
        $proveniencia = $request->proveniencia === 'Outro' ? ($request->outro_proveniencia ?? 'Não informado') : $request->proveniencia;
        $instituicao = $request->instituicao === 'Outro' ? ($request->outra_instituicao ?? 'Não informado') : $request->instituicao;
        $meioTransporte = $request->meio_transporte === 'Outro' ? ($request->outro_meio ?? 'Não informado') : $request->meio_transporte;



        // Cria registro de movimento
        $registro = RegistroMovimento::create([
            'pessoa_id'         => $pessoa->id,
            'idade'             => $validatedPessoa['idade'] ?? null,
            'proveniencia'      => $proveniencia,
            'instituicao'       => $instituicao,
            'meio_transporte'   => $meioTransporte,
            'movimento'         => $request->movimento,
            'situacao'          => $request->situacao,
            'data'              => $request->data,
            'local_entrada'     => $request->local_entrada,
            'outras_informacao' => $request->outras_informacao,
            'tem_mercadoria'    => $request->boolean('tem_mercadoria'),
            'acompanhado'       => $request->boolean('acompanhado'),
            'mercadorias'       => $request->mercadorias,
            'acompanhantes'     => $request->acompanhantes,
            'descricao_do_meio' => $validatedPessoa['descricao_do_meio'] ?? null,
            'image'             => $path,
            'user_id'           => $id_utilizador,
            'posto'             => Auth::user()->posto?->nome,


        ]);

        DB::commit();
        return redirect()->route('registro_movimentos.create')
        ->with('success', 'Registro cadastrado com sucesso!')
        ->with('registro', [
        'id_movimento'   => $registro->id,
        'nome' => $pessoa->nome,
        'pessoa_id'=> $pessoa->id,

    ]);
    } catch (\Throwable $e) {
        DB::rollBack();
        if (!empty($path)) {
            Storage::disk('public')->delete($path);
        }
        Log::error('Erro ao cadastrar registro: ' . $e->getMessage(), ['stack' => $e->getTraceAsString()]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'Erro ao salvar o registro: ' . $e->getMessage());
    }
}

public function gerarPdf($id)
{
    $registro = RegistroMovimento::with(['pessoa.morada', 'pessoa.user'])->findOrFail($id);

    $pdf = Pdf::loadView('relatorios.registro_pdf', compact('registro'))
        ->setPaper('A4', 'portrait');

    $nome = 'Ficha_Movimento_' . preg_replace('/[^A-Za-z0-9]/', '_', $registro->pessoa->nome) . '.pdf';

    return $pdf->stream($nome);
}



////////////actualizar

    /**
     * Atualizar registro
     */
    public function update(Request $request, $id)
{
    DB::beginTransaction();

    try {
        $registro = RegistroMovimento::with('pessoa')->findOrFail($id);
        $pessoa   = $registro->pessoa;

        // Validação parcial (somente campos que podem vir)
        $validatedPessoa = $request->validate([
            'nome'           => 'nullable|string|max:150',
            'n_doc'          => 'nullable|string|max:50',
            'document_type'  => 'nullable|string|max:50',
            'pai'            => 'nullable|string|max:150',
            'mae'            => 'nullable|string|max:150',
            'genero'         => 'nullable|in:Masculino,Feminino',
            'idade'          => 'nullable|integer|min:0|max:120',
            'nacionalidade'  => 'nullable|string|max:100',
            'profissao'      => 'nullable|string|max:100',
            'descricao_do_meio' => 'nullable|string|max:255',
        ]);

        $moradaData = $request->validate([
            'pais'       => 'nullable|string|max:100',
            'provincia'  => 'nullable|string|max:100',
            'municipio'  => 'nullable|string|max:100',
            'bairro'     => 'nullable|string|max:100',
            'rua'        => 'nullable|string|max:150',
            'desc_morada'=> 'nullable|string',
        ]);

        // Atualizar ou criar Morada
        if (array_filter($moradaData)) {
            if ($pessoa->id_morada) {
                $morada = Morada::find($pessoa->id_morada);
                $morada->update(array_filter($moradaData));
            } else {
                $morada = Morada::create($moradaData);
                $pessoa->id_morada = $morada->id;
            }
        }

        // Upload de imagem
        if ($request->hasFile('image')) {
            if ($registro->image) {
                Storage::disk('public')->delete($registro->image);
            }
            $path = $request->file('image')->store('img_movimento', 'public');
            $registro->image = $path;
            $pessoa->foto = $path;
        }

        // Atualizar Pessoa (somente campos enviados)
        $pessoa->fill(array_filter([
            'nome'             => $validatedPessoa['nome'] ?? null,
            'n_doc'            => $validatedPessoa['n_doc'] ?? null,
            'tipo_doc'         => $validatedPessoa['document_type'] ?? null,
            'sexo'             => $validatedPessoa['genero'] ?? null,
            'data_nascimento'  => isset($validatedPessoa['idade'])
                                    ? now()->subYears($validatedPessoa['idade'])->format('Y-m-d')
                                    : null,
            'nacionalidade'    => $validatedPessoa['nacionalidade'] ?? null,
            'profissao'        => $validatedPessoa['profissao'] ?? null,
            'desc'             => $validatedPessoa['descricao_do_meio'] ?? null,
            'pai'              => $request->pai,
            'mae'              => $request->mae,
        ], fn($value) => !is_null($value))); // remove nulos
        $pessoa->save();

        // Campos de registro
        $registroData = array_filter([
            'movimento'         => $request->movimento,
            'situacao'          => $request->situacao,
            'data'              => $request->data,
            'idade'             => $validatedPessoa['idade'] ?? null,
            'proveniencia'      => $request->proveniencia === 'Outro'
                                        ? ($request->outro_proveniencia ?? 'Não informado')
                                        : $request->proveniencia,
            'instituicao'       => $request->instituicao === 'Outro'
                                        ? ($request->outra_instituicao ?? 'Não informado')
                                        : $request->instituicao,
            'meio_transporte'   => $request->meio_transporte === 'Outro'
                                        ? ($request->outro_meio ?? 'Não informado')
                                        : $request->meio_transporte,
            'descricao_do_meio' => $validatedPessoa['descricao_do_meio'] ?? null,
            'outras_informacao' => $request->outras_informacao,
            'local_entrada'     => $request->local_entrada,
            'acompanhado'       => $request->boolean('acompanhado'),
            'tem_mercadoria'    => $request->boolean('tem_mercadoria'),
            'acompanhantes'     => $request->acompanhantes,
            'mercadorias'       => $request->mercadorias,
        ], fn($value) => !is_null($value));

        $registro->update($registroData);

        DB::commit();

        return redirect()->route('registro_movimentos.index')
                         ->with('success', 'Registro atualizado com sucesso!');
    } catch (\Throwable $e) {
        DB::rollBack();
        Log::error('Erro ao atualizar registro: ' . $e->getMessage(), [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'Erro ao atualizar: ' . $e->getMessage());
    }
}



     /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $registro = RegistroMovimento::findOrFail($id);
        $pessoas  = Pessoa::all();
        return view('registromovimentos.edit', compact('registro', 'pessoas'));
    }

}

