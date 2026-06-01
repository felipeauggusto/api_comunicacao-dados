<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('usuario_id')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'  => 'required|email|max:255',
            'senha'  => 'required|string|min:6|max:100',
        ], [
            'email.required'  => 'O e-mail é obrigatório.',
            'email.email'     => 'Informe um e-mail válido.',
            'senha.required'  => 'A senha é obrigatória.',
            'senha.min'       => 'A senha deve ter pelo menos 6 caracteres.',
        ]);

        // Proteção contra brute-force: máximo 5 tentativas por minuto
        $chave = 'login:' . $request->ip();
        if (RateLimiter::tooManyAttempts($chave, 5)) {
            $segundos = RateLimiter::availableIn($chave);
            return back()->with('erro', "Muitas tentativas. Tente novamente em {$segundos} segundos.");
        }

        $usuario = User::where('email', $request->input('email'))->first();

        if (! $usuario || ! Hash::check($request->input('senha'), $usuario->password)) {
            RateLimiter::hit($chave, 60);
            return back()->with('erro', 'E-mail ou senha inválidos.')->withInput(['email' => $request->input('email')]);
        }

        RateLimiter::clear($chave);

        $request->session()->regenerate(); // Previne session fixation

        session([
            'usuario_id'      => $usuario->id,
            'usuario_nome'    => $usuario->name,
            'ultima_atividade' => time(),
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->route('login')->with('sucesso', 'Você saiu com sucesso.');
    }
}
