<?php

namespace App\Http\Controllers;

use App\Models\Pessoa;
use App\Models\Posto;
use App\Models\RegistroMovimento;
use App\Models\Veiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class VeiculoController extends Controller
{
    /**
     * Lista todos os veículos
     */
  public function index()
{
    $veiculos = Veiculo::with(['pessoa', 'posto'])->get();
    return view('veiculos.index', compact('veiculos'));
}
public function edit($id)
{
    // Busca o veículo pelo ID
    $veiculo = Veiculo::with(['pessoa', 'posto'])->findOrFail($id);

    // Também pode ser necessário trazer pessoas e postos
    $pessoas = Pessoa::all();
    $postos  = Posto::all();

    // Retorna para a view de edição
    return view('veiculos.edit', compact('veiculo', 'pessoas', 'postos'));
}
// Exibe formulário de criação
    public function create(Request $request )
{
     $movimento = RegistroMovimento::findOrFail($request->id_movimento);
    $pessoas = Pessoa::all();
    $postos = Posto::all();
    // valida se pertence ao posto do usuário logado
    //dd($movimento->user->posto_id,Auth::user()->posto_id);
    if ($movimento->user->posto_id !== Auth::user()->posto_id) {
        abort(403, 'Você não tem permissão para acessar este movimento.');
    }

    return view('veiculos.create', compact('pessoas', 'postos'));
}
    /**
     * Registra um novo veículo
     */
//        $validated['posto_id'] = Auth::user()->posto_id; dd($validated);

public function store(Request $request)
{
    DB::beginTransaction();

    try {
         // dd($validated);
        $validated = $request->validate([
    'registromovimentos_id' => 'required|exists:registromovimentos,id',
    'proprietario_id' => 'required|exists:pessoas,id',
    //'posto_id' => 'required|exists:postos,id',

    'matricula' => 'required|string|max:20|unique:veiculos,matricula',
    'tipo_veiculo' => 'required|string|max:50',
    'marca' => 'required|string|max:100',
    'modelo' => 'nullable|string|max:100',
    'cor' => 'nullable|string|max:50',
    'pais_origem' => 'required|string|max:100',
    'ano_fabrico' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),

    'n_chassi' => 'nullable|string|max:50|unique:veiculos,n_chassi',
    'n_motor' => 'nullable|string|max:50|unique:veiculos,n_motor',

    'dsc' => 'nullable|string',
    'estado' => 'required|in:Ativo,Inativo,Apreendido',
    'finalidade' => 'required|in:Passageiros,Carga,Misto',
], [
    'registromovimentos_id.required' => 'O campo movimento é obrigatório.',
    'registromovimentos_id.exists'   => 'O movimento selecionado não existe.',

    'proprietario_id.required' => 'O proprietário é obrigatório.',
    'proprietario_id.exists'   => 'O proprietário selecionado não existe.',

   // 'posto_id.required' => 'O posto é obrigatório.',
   // 'posto_id.exists'   => 'O posto selecionado não existe.',

    'matricula.required' => 'A matrícula é obrigatória.',
    'matricula.unique'   => 'Esta matrícula já está registrada.',

    'n_chassi.unique' => 'O número de chassi já está em uso.',
    'n_motor.unique'  => 'O número do motor já está em uso.',
]);
    $validated['user_id'] = Auth::user()->id;
    $validated['posto_id'] = Auth::user()->posto_id;

        Veiculo::create($validated);

        DB::commit();

        return back()->with('success', '✅ Veículo cadastrado com sucesso!');
    }
    catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        return back()
            ->withErrors($e->errors())
            ->withInput()
            ->with('error', '⚠️ Existem erros de validação no formulário.');
    }
    catch (\Throwable $e) { // pega QUALQUER erro (PDO, SQL, etc.)
        DB::rollBack();

        // Registra o erro no log do Laravel (storage/logs/laravel.log)
        Log::error('Erro ao cadastrar veículo: ' . $e->getMessage(), [
            'stack' => $e->getTraceAsString()
        ]);

        return back()
            ->with('error', '❌ Erro inesperado ao cadastrar veículo. Detalhes: ' . $e->getMessage())
            ->withInput();
    }
}




    /**
     * Exibe detalhes de um veículo
     */
    public function show(Veiculo $veiculo)
    {
        return response()->json($veiculo->load(['pessoa', 'posto']));
    }

    /**
     * Atualiza dados de um veículo
     */
    public function update(Request $request, Veiculo $veiculo)
    {
        $validated = $request->validate([
            'tipo_veiculo'   => 'sometimes|string|max:50',
            'marca'          => 'sometimes|string|max:100',
            'modelo'         => 'nullable|string|max:100',
            'cor'            => 'nullable|string|max:50',
            'matricula'      => 'sometimes|string|max:20|unique:veiculos,matricula,' . $veiculo->id,
            'pais_origem'    => 'sometimes|string|max:100',
            'ano_fabrico'    => 'nullable|digits:4|integer',
            'n_chassi'       => 'nullable|string|max:50|unique:veiculos,n_chassi,' . $veiculo->id,
            'n_motor'        => 'nullable|string|max:50|unique:veiculos,n_motor,' . $veiculo->id,
            'finalidade'     => 'sometimes|in:Passageiros,Carga,Misto',
            'proprietario_id'=> 'sometimes|exists:pessoas,id',
            'posto_id'       => 'sometimes|exists:postos_fronteira,id',
            'estado'         => 'in:Ativo,Inativo,Apreendido',
        ]);

        $veiculo->update($validated);

        return response()->json([
            'message' => 'Veículo atualizado com sucesso!',
            'data' => $veiculo
        ]);
    }

    /**
     * Remove um veículo
     */
    public function destroy(Veiculo $veiculo)
    {
        $veiculo->delete();

        return response()->json([
            'message' => 'Veículo removido com sucesso!'
        ]);
    }
}
