<?php

// app/Models/RegistroMovimento.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroMovimento extends Model
{  protected $table = 'registromovimentos';
    protected $fillable = [
        'pessoa_id',
        'movimento',
        'situacao',
        'data',
        'proveniencia',
        //'outro_proveniencia',
        'idade',
        'local_entrada',
        'acompanhado',
        'acompanhantes',
        'tem_mercadoria',
        'mercadorias',
        'instituicao',
        //'outra_instituicao',
        'meio_transporte',
        //'outro_meio',
        'descricao_do_meio',
        'outras_informacao',
        'image',
        'user_id',
        'posto',
    ];

    protected $casts = [
        'acompanhantes' => 'array',
        'mercadorias' => 'array',
        'data' => 'date',
        'acompanhado' => 'boolean',
        'tem_mercadoria' => 'boolean',
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class);
    }

    public function user()
{
    return $this->belongsTo(User::class);
}

}
