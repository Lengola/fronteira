<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    /** @use HasFactory<\Database\Factories\VeiculoFactory> */
    use HasFactory;

    protected $fillable = [
        'tipo_veiculo',
        'marca',
        'modelo',
        'cor',
        'matricula',
        'pais_origem',
        'ano_fabrico',
        'n_chassi',
        'n_motor',
        'finalidade',
        'proprietario_id',
        'posto_id',
        'estado',
        'registromovimentos_id',
        'user_id'
    ];

    // 🔗 Relacionamentos
    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'proprietario_id');
    }

    public function posto()
    {
        return $this->belongsTo(Posto::class, 'posto_id');
    }


}
