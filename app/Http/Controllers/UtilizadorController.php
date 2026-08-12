<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pessoa;
use App\Models\Posto;
use App\Models\Morada;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UtilizadorController extends Controller
{

public function changePassword(Request $request)
{
    $user = auth()->user(); // Usuário autenticado

    // Validação
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed', // o campo 'new_password_confirmation' deve existir no form
    ]);

    // Verifica se a senha atual está correta
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'A senha atual está incorreta.']);
    }

    // Verifica se a nova senha é diferente da atual
    if ($request->current_password === $request->new_password) {
        return back()->withErrors(['new_password' => 'A nova senha deve ser diferente da atual.']);
    }

    // Atualiza a senha
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Senha atualizada com sucesso.');
}


    public function pesquisarBi(Request $request)
{
    $bi = $request->input('n_doc');
    $pessoa = Pessoa::where('n_doc', $bi)->first();

    return view('welcome', [
        'pessoa' => $pessoa,
        'bi_informado' => $bi
    ]);
}

    public function index()
{
    //$utilizadores = User::with(['pessoa', 'posto'])->get();
    $user = Auth::user();

    if ($user->role === 'Admin') {
        // Admin só vê usuários do mesmo posto
        $utilizadores = User::with(['pessoa', 'posto'])
            ->where('posto_id', $user->posto_id)
            ->get();
    } else {
        // Outros veem todos (ou defina outro filtro)
        $utilizadores = User::with(['pessoa', 'posto'])->get();
    }
    return view('utilizadores.index', compact('utilizadores'));
}


    public function create()
    {
        // Carrega postos para o select
        $postos = Posto::all();
        return view('utilizadores.create', compact('postos'));
    }


    public function toggleEstado($id)
{
    $user = User::findOrFail($id);
    if ($user->role === 'AdminMax') {
        return redirect()->route('utilizadores.index')
                         ->with('error', 'Não é permitido Desativar Administrador Maximo!');
    }
    $user = User::findOrFail($id);
    $user->estado = $user->estado === 'Ativo' ? 'Inativo' : 'Ativo';
    $user->save();

    return redirect()->back()->with('success', 'Estado do Utilizador atualizado com sucesso.');
}



    public function store(Request $request)
{
    try {


        $validated = $request->validate([
            'nome' => 'required|string|max:150',
            'bi' => 'nullable|string|max:50|unique:pessoas,n_doc',
            'nip' => 'required|string|max:100|unique:users,nip',
            'email' => 'required|email|unique:users,email',
            'genero' => 'required|in:Masculino,Feminino',
            'tipo' => 'required|in:Admin,Operador,Fiscal',
            'data_nascimento' => 'required|date',
            'posto_id' => 'required|exists:postos,id',
            //'senha' => 'required|min:6',
            'image' => 'nullable|image|max:3072',

            // dados da morada
            'pais' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'municipio' => 'nullable|string|max:100',
            'bairro' => 'nullable|string|max:100',
            'rua' => 'nullable|string|max:150',
            'desc_morada' => 'nullable|string',
        ]);

        $id_morada = null;

        // se informou pais/provincia etc, cadastra a morada
        if($request->filled(['pais','provincia','municipio','bairro'])) {
            $morada = Morada::create([
                'pais' => $validated['pais'],
                'provincia' => $validated['provincia'],
                'municipio' => $validated['municipio'],
                'bairro' => $validated['bairro'],
                'rua' => $validated['rua'],
                'desc' => $validated['desc_morada'] ?? null,
            ]);
            $id_morada = $morada->id;
        }

        // cria pessoa
        $pessoa = Pessoa::create([
            'nome' => $validated['nome'],
            'n_doc' => $validated['bi'],
            'sexo' => $validated['genero'],
            'data_nascimento' => $validated['data_nascimento'],
            'nacionalidade' => 'Angolana',
            'desc' => 'Cadastro automático',
            'foto' => null,
            'id_morada' => $id_morada,
            'tipo_doc' => null,
            'profissao' => null,
        ]);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('users', 'public')
            : null;

        User::create([
            'nip' => $validated['nip'],
            'email' => $validated['email'],
            'estado' => 'Inativo',
            'role' => $validated['tipo'],
            'password' => Hash::make("l1245678"),
            'posto_id' => $validated['posto_id'],
            'pessoa_id' => $pessoa->id,
            'current_team_id' => null,
            'profile_photo_path' => $path,
        ]);

        return redirect()->route('utilizadores.index')->with('success', 'Usuário cadastrado com sucesso!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        return back()->with('error', 'Erro ao cadastrar: ' . $e->getMessage())->withInput();
    }
}



public function destroy($id)
{
    $user = User::findOrFail($id);

    // impede deletar o próprio usuário logado
    if (Auth::id() === $user->id) {
        return redirect()->route('utilizadores.index')
                         ->with('error', 'Você não pode eliminar o seu próprio usuário enquanto estiver logado.');
    }

    // impede deletar um Admin
    if ($user->role === 'Admin') {
        return redirect()->route('utilizadores.index')
                         ->with('error', 'Não é permitido eliminar um usuário do tipo Admin!');
    }
    // impede deletar um Admin
    if ($user->role === 'AdminMax') {
        return redirect()->route('utilizadores.index')
                         ->with('error', 'Não é permitido eliminar um usuário do tipo AdminMax!');
    }

    $user->delete();

    return redirect()->route('utilizadores.index')
                     ->with('success', 'Usuário eliminado com sucesso!');
}

public function edit($id)
{
    $user = User::with('pessoa')->findOrFail($id);
    $postos = Posto::all();

    if (auth()->user()->role === 'Operador' && auth()->id() !== $user->id) {
        abort(403, 'Acesso negado!');
    }

    return view('utilizadores.edit', compact('user', 'postos'));
}

//atualizar
/*public function update(Request $request, $id)
{
    try {
        $user = User::findOrFail($id);

        // Se operador e não for o mesmo ID -> bloqueia
    if (auth()->user()->role === 'Operador' && auth()->id() !== $user->id) {
        abort(403, 'Acesso negado!');
    }

        $pessoa = $user->pessoa; // relacionamento com Pessoa
        $morada = $pessoa?->morada; // relacionamento com Morada

        // Validação flexível (sem unique no mesmo registro atual)
        $validated = $request->validate([
            'nome' => 'nullable|string|max:150',
            'bi' => 'nullable|string|max:50|unique:pessoas,n_doc,' . $pessoa->id,
            'nip' => 'nullable|string|max:100|unique:users,nip,' . $user->id,
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'genero' => 'nullable|in:Masculino,Feminino',
            'tipo' => 'nullable|in:Admin,Operador,Fiscal',
            'data_nascimento' => 'nullable|date',
            'posto_id' => 'nullable|exists:postos,id',
            'senha' => 'nullable|min:6',
            'image' => 'nullable|image|max:3072',

            // dados da morada
            'pais' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'municipio' => 'nullable|string|max:100',
            'bairro' => 'nullable|string|max:100',
            'rua' => 'nullable|string|max:150',
            'desc_morada' => 'nullable|string',
        ]);
         //dd($validated);
        // Atualiza morada só se vier dados
        if ($request->filled(['pais','provincia','municipio','bairro'])) {
            if ($morada) {
                $morada->update([
                    'pais' => $validated['pais'] ?? $morada->pais,
                    'provincia' => $validated['provincia'] ?? $morada->provincia,
                    'municipio' => $validated['municipio'] ?? $morada->municipio,
                    'bairro' => $validated['bairro'] ?? $morada->bairro,
                    'rua' => $validated['rua'] ?? $morada->rua,
                    'desc' => $validated['desc_morada'] ?? $morada->desc,
                ]);
            } else {
                $morada = Morada::create([
                    'pais' => $validated['pais'],
                    'provincia' => $validated['provincia'],
                    'municipio' => $validated['municipio'],
                    'bairro' => $validated['bairro'],
                    'rua' => $validated['rua'] ?? null,
                    'desc' => $validated['desc_morada'] ?? null,
                ]);
                $pessoa->id_morada = $morada->id;
            }
        }

        // Atualiza pessoa (apenas campos enviados)
        $pessoa->fill(array_filter([
            'nome' => $validated['nome'] ?? null,
            'n_doc' => $validated['bi'] ?? null,
            'sexo' => $validated['genero'] ?? null,
            'data_nascimento' => $validated['data_nascimento'] ?? null,

        ], fn($v) => !is_null($v)));

        $pessoa->save();

        // Upload da imagem (se enviada)
        if ($request->hasFile('image')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $path = $request->file('image')->store('users', 'public');
            $user->profile_photo_path = $path;
        }

        // Atualiza user (somente campos enviados)
        $user->fill(array_filter([
            'nip' => $validated['nip'] ?? null,
            'email' => $validated['email'] ?? null,
            'role' => $validated['tipo'] ?? null,
            'posto_id' => $validated['posto_id'] ?? null,
            'password' => $validated['senha'] ? Hash::make($validated['senha']) : null,

        ], fn($v) => !is_null($v)));
        dd($user->getDirty());

        $user->save();

        return redirect()->route('utilizadores.index')->with('success', 'Usuário atualizado com sucesso!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        return back()->with('error', 'Erro ao atualizar: ' . $e->getMessage())->withInput();
    }
}*/

public function update(Request $request, $id)
{
    try {
        $user = User::with('pessoa')->findOrFail($id);

        $validated = $request->validate([
            'nome' => 'sometimes|required|string|max:150',
            'bi' => 'nullable|string|max:50|unique:pessoas,n_doc,' . $user->pessoa_id,
            'nip' => 'sometimes|required|string|max:100|unique:users,nip,' . $user->id,
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'genero' => 'sometimes|required|in:Masculino,Feminino',
            'tipo' => 'sometimes|required|in:Admin,Operador,Fiscal',
            'data_nascimento' => 'sometimes|required|date',
            'posto_id' => 'sometimes|required|exists:postos,id',
            'image' => 'nullable|image|max:3072',

            // dados da morada
            'pais' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'municipio' => 'nullable|string|max:100',
            'bairro' => 'nullable|string|max:100',
            'rua' => 'nullable|string|max:150',
            'desc_morada' => 'nullable|string',
        ]);

        // Atualizar morada se informado
        if ($request->filled(['pais','provincia','municipio','bairro'])) {
            if ($user->pessoa->id_morada) {
                // já tem morada, apenas atualiza
                $morada = Morada::find($user->pessoa->id_morada);
                $morada->update([
                    'pais' => $validated['pais'],
                    'provincia' => $validated['provincia'],
                    'municipio' => $validated['municipio'],
                    'bairro' => $validated['bairro'],
                    'rua' => $validated['rua'] ?? null,
                    'desc' => $validated['desc_morada'] ?? null,
                ]);
            } else {
                // cria nova morada e vincula
                $morada = Morada::create([
                    'pais' => $validated['pais'],
                    'provincia' => $validated['provincia'],
                    'municipio' => $validated['municipio'],
                    'bairro' => $validated['bairro'],
                    'rua' => $validated['rua'] ?? null,
                    'desc' => $validated['desc_morada'] ?? null,
                ]);
                $user->pessoa->update(['id_morada' => $morada->id]);
            }
        }

        // Atualizar pessoa
        $dadosPessoa = [];
        if (isset($validated['nome'])) $dadosPessoa['nome'] = $validated['nome'];
        if (isset($validated['bi'])) $dadosPessoa['n_doc'] = $validated['bi'];
        if (isset($validated['genero'])) $dadosPessoa['sexo'] = $validated['genero'];
        if (isset($validated['data_nascimento'])) $dadosPessoa['data_nascimento'] = $validated['data_nascimento'];

        if (!empty($dadosPessoa)) {
            $user->pessoa->update($dadosPessoa);
        }

        // Atualizar imagem se enviada
        if ($request->hasFile('image')) {
            if ($user->profile_photo_path && \Storage::disk('public')->exists($user->profile_photo_path)) {
                \Storage::disk('public')->delete($user->profile_photo_path);
            }

            $path = $request->file('image')->store('users', 'public');
            $user->profile_photo_path = $path;
        }

        // Atualizar dados do usuário
        if (isset($validated['nip'])) $user->nip = $validated['nip'];
        if (isset($validated['email'])) $user->email = $validated['email'];
        if (isset($validated['tipo'])) $user->role = $validated['tipo'];
        if (isset($validated['posto_id'])) $user->posto_id = $validated['posto_id'];

        $user->save();

        return back()->with('success', 'Usuário atualizado com sucesso!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        return back()->with('error', 'Erro ao atualizar: ' . $e->getMessage())->withInput();
    }
}








}
