<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /**
     * Exibe o formulário de login do sistema.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Processa a autenticação do usuário.
     */
    public function login(Request $request): Response|RedirectResponse|JsonResponse
    {
        $dados = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'perfil' => ['nullable', 'string', 'in:admin,ong'],
        ], [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'password.required' => 'O campo senha é obrigatório.',
        ]);

        $credentials = [
            'email' => $dados['email'],
            'password' => $dados['password'],
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if (!empty($dados['perfil']) && $user->role !== $dados['perfil']) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $perfilConta = $user->isAdmin() ? 'Administrador' : 'ONG';
                $perfilSelecionado = $dados['perfil'] === 'admin' ? 'Administrador' : 'ONG';
                $msg = "Esta conta pertence ao perfil '{$perfilConta}', mas a opção '{$perfilSelecionado}' estava selecionada. Alterne a opção acima para prosseguir.";

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => $msg,
                        'errors' => ['perfil' => [$msg]],
                    ], 422);
                }

                return back()
                    ->withErrors(['perfil' => $msg])
                    ->onlyInput('email', 'perfil');
            }

            // Se for ONG no primeiro login com senha temporária
            if ($user->isOng() && $user->precisa_trocar_senha) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'need_password_change' => true,
                        'message' => 'Primeiro acesso detectado. Para sua segurança, defina uma nova senha definitiva.',
                        'csrf_token' => csrf_token(),
                    ]);
                }

                return redirect()->route('login')
                    ->with('warning', 'Primeiro acesso detectado. Por favor, defina sua nova senha para acessar o painel.');
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'profile_complete' => true,
                    'redirect_url' => $user->isAdmin() ? route('admin.dashboard') : route('ong.dashboard'),
                ]);
            }

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user->isOng()) {
                return redirect()->intended(route('ong.dashboard'));
            }

            return redirect()->intended(route('publico.home'));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'As credenciais fornecidas não conferem com nossos registros.',
                'errors' => [
                    'email' => ['As credenciais fornecidas não conferem com nossos registros.'],
                ],
            ], 422);
        }

        return back()
            ->withErrors([
                'email' => 'As credenciais fornecidas não conferem com nossos registros.',
            ])
            ->onlyInput('email', 'perfil');
    }

    /**
     * Define a nova senha definitiva no primeiro login da ONG.
     */
    public function trocarSenhaPrimeiroAcesso(Request $request): JsonResponse|RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user || ! $user->isOng()) {
            abort(403, 'Acesso não autorizado.');
        }

        if (! $user->precisa_trocar_senha) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sua senha já está atualizada.',
                    'redirect_url' => route('ong.dashboard'),
                ]);
            }

            return redirect()->route('ong.dashboard');
        }

        $request->validate([
            'nova_senha' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nova_senha.required' => 'O campo nova senha é obrigatório.',
            'nova_senha.min' => 'A nova senha deve ter no mínimo 8 caracteres.',
            'nova_senha.confirmed' => 'A confirmação da nova senha não confere.',
        ]);

        $user->update([
            'password' => Hash::make($request->input('nova_senha')),
            'precisa_trocar_senha' => false,
        ]);

        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Senha alterada com sucesso! Redirecionando para o seu painel...',
                'redirect_url' => route('ong.dashboard'),
            ]);
        }

        return redirect()->route('ong.dashboard')
            ->with('success', 'Senha definitiva configurada com sucesso!');
    }

    /**
     * Finaliza a sessão do usuário autenticado.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Você saiu da sua conta com sucesso.');
    }
}
