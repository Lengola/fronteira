<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posto extends Model
{
    /** @use HasFactory<\Database\Factories\PostoFactory> */
    use HasFactory;

     /*protected $fillable = [
        'nome', 'localizacao', 'latitude', 'longitude', 'tipo', 'estado', 'desc'
    ];*/
     protected $fillable = [
        'nome',
        'id_morada',
        'latitude',
        'longitude',
        'tipo',
        'estado',
        'desc',
        'user_id'
    ];

   /**
     * Relacionamento com User
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relacionamento com Morada
     */
    public function morada()
    {
        return $this->belongsTo(Morada::class, 'id_morada');
    }

}
