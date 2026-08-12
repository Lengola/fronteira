<?php

namespace App\Providers;

 use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthServiceProvider extends ServiceProvider
{

    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {//role', ['Admin', 'Operador', 'Fiscal']
        // Gate para acessar painel de admin
        Gate::define('acessar-admin', function (User $user) {


            return $user->isAdmin() || $user->AdminL() || $user->AdminMax();
        });

       // Gate para acessar painel do Operador
        Gate::define('acessar-Operador', function (User $user) {
            return $user->isOperador()|| $user->isAdmin() || $user->AdminL() || $user->AdminMax();
        });

            // Gate para visualizar Fiscal (qualquer usuário logado)
        Gate::define('acessar-Fiscal', function (User $user) {
            return in_array($user->role, ['Admin', 'Operador', 'Fiscal','AdminMax']);
        });

         Gate::define('acessar-AdminMax', function (User $user) {
           return $user->AdminL() || $user->AdminMax();
        });

    }
}
