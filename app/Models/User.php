<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'nip',
        'email',
        'estado',
        'role',
        'password',
        'posto_id',
        'pessoa_id',
        'current_team_id',
        'profile_photo_path',
    ];




    public function pessoa()
{
    return $this->belongsTo(Pessoa::class);
}

public function posto()
{
    return $this->belongsTo(Posto::class);
}
//-----------------------------------------  ['Admin', 'Operador', 'Fiscal']
//AdminMax

public function AdminMax()
{
    return $this->role === 'AdminMax' ;
}

public function AdminL()
{
    return $this->role === 'AdminL' ;
}

public function isAdmin()
{
    return $this->role === 'Admin' ;
}

public function isOperador()
{
    return $this->role === 'Operador';
}

public function isFiscal()
{
    return $this->role === 'Fiscal';
}

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
