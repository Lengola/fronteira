<?php 

// app/Models/Meio.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meio extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'user_id',
        'posto_id',
        'nome',
        'numero_serie',
        'descricao',
        'estado',
        'data_aquisicao',
        'localizacao',
        'responsavel',
    ];

    protected $dates = ['data_aquisicao'];
}
