<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//  $data['autor'] = 'Admin'; // ou auth()->user()->name
        //$data['publicado_em'] = now();

class Noticia extends Model
{
    protected $fillable = [
        'titulo', 'resumo', 'conteudo', 'imagem', 'autor', 'publicado','user_id',
        'posto_id',
    ];

    public function posto()
{
    return $this->belongsTo(Posto::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}
}
