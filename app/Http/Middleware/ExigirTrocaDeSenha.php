<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExigirTrocaDeSenha
{
    /**
     * Impede que usuários ONG acessem rotas do painel caso ainda precisem redefinir a senha temporária.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isOng() && $user->precisa_trocar_senha) {
            if (! $request->routeIs('ong.primeiro-acesso.*') && ! $request->routeIs('logout')) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'need_password_change' => true,
                        'message' => 'É obrigatório alterar a senha temporária antes de acessar o sistema.',
                    ], 403);
                }

                return redirect()->route('login')
                    ->with('warning', 'É necessário definir sua senha definitiva para acessar o painel.');
            }
        }

        return $next($request);
    }
}
