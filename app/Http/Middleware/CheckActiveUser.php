<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Se estiver logado e o campo 'active' for falso/0
        if (Auth::check() && (int) Auth::user()->active === 0) {
            // Faz o logout do usuário
            Auth::logout();

            // Invalida a sessão atual para evitar problemas de cache/sessão pendente
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Redireciona para o login com a mensagem informando a inatividade
            return redirect()->route('login')->with('error', 'Conta inativa.');
        }

        return $next($request);
    }
}