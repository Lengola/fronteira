<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pessoa extends Model
{
    /** @use HasFactory<\Database\Factories\PessoaFactory> */
    use HasFactory;

     protected $fillable = [
        'nome',
        'n_doc',
        'pai',
        'mae',
        'tipo_doc',
        'sexo',
        'data_nascimento',
        'nacionalidade',
        'profissao',
        'id_morada',
        'foto',
        'desc',
    ];


/**$pessoa = Pessoa::create([
                'nome' => $u['nome'],
                'bi' => strtoupper(Str::random(9)),
                'sexo' => 'Masculino',
                'data_nascimento' => '1990-01-01',
                'nacionalidade' => 'Angolana',
                'profissao' => 'Não',
                'residencia' => 'Não',
                'desc' => 'Cadastro automático pelo Seeder',
            ]); */

public function user()
{
    return $this->hasOne(User::class);
}

/**
     * Relacionamento com Morada
     */
    public function morada()
    {
        return $this->belongsTo(Morada::class, 'id_morada');
    }

}
