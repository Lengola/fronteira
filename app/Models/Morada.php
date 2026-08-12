<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Morada extends Model
{
    use HasFactory;

    protected $fillable = [
        'pais',
        'provincia',
        'municipio',
        'bairro',
        'rua',
        'desc',
    ];

    /**
     * Se tiver relacionamento (ex.: morada tem muitos postos ou pessoas)
     */
    public function postos()
    {
        return $this->hasMany(Posto::class, 'id_morada');
    }

    public function pessoas()
    {
        return $this->hasMany(Pessoa::class, 'id_morada');
    }
}
