<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAuthor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // VERIFICAÇÃO DE SEGURANÇA
        // Se o usuário não estiver logado OU não for autor...
        if (!auth()->check() || !auth()->user()->is_author) {
            // ... redireciona para a Vitrine com um aviso.
            return redirect('/')->with('error', 'Acesso restrito apenas para autores.');
        }

        return $next($request);
    }
}
