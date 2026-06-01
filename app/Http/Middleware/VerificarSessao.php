<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarSessao
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('usuario_id')) {
            return redirect()->route('login')->with('erro', 'Faça login para continuar.');
        }

        // Verifica se a sessão expirou por inatividade (30 minutos)
        $ultimaAtividade = $request->session()->get('ultima_atividade');
        $tempoLimite = config('session.lifetime') * 60; // minutos → segundos

        if ($ultimaAtividade && (time() - $ultimaAtividade) > $tempoLimite) {
            $request->session()->flush();
            return redirect()->route('login')->with('erro', 'Sua sessão expirou. Faça login novamente.');
        }

        $request->session()->put('ultima_atividade', time());

        return $next($request);
    }
}
