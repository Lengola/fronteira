<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class VerificarEstado
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user->posto && $user->posto->estado === 'Inativo') {
            return response()->view('postos.bloqueado');
        }

        if ($user->estado === 'Inativo') {
            return response()->view('utilizadores.bloqueado');
        }

        return $next($request);
    }
}
