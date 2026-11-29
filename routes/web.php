<?php

use Illuminate\Support\Facades\Route;

// Importação dos Controllers de Autenticação
use App\Http\Controllers\Auth\LoginController;

// Importação dos Controllers organizados por perfil
use App\Http\Controllers\Publico\HomeController as PublicoHomeController;
use App\Http\Controllers\Publico\PontoDeColetaController as PublicoPontoDeColetaController;
use App\Http\Controllers\Publico\OngController as PublicoOngController;

use App\Http\Controllers\Ong\DashboardController as OngDashboardController;
use App\Http\Controllers\Ong\PerfilController as OngPerfilController;
use App\Http\Controllers\Ong\PontoDeColetaController as OngPontoDeColetaController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OngController as AdminOngController;
use App\Http\Controllers\Admin\SolicitacaoAlteracaoController as AdminSolicitacaoAlteracaoController;

/*
|--------------------------------------------------------------------------
| 1. Rotas de Autenticação (Login / Logout)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| 2. Rotas Públicas (Visitante / Usuário Comum - Sem necessidade de Login)
|--------------------------------------------------------------------------
*/
Route::name('publico.')->group(function () {
    // Página inicial do sistema
    Route::get('/', [PublicoHomeController::class, 'index'])->name('home');
    Route::get('/api/pontos-coleta', [PublicoHomeController::class, 'apiPontos'])->name('api.pontos');
    Route::get('/sobre-nos', [PublicoHomeController::class, 'sobre'])->name('sobre');
    Route::get('/fale-conosco', [PublicoHomeController::class, 'contato'])->name('contato');
    Route::post('/fale-conosco', [PublicoHomeController::class, 'enviarContato'])->name('contato.enviar');

    // Consulta de detalhes de pontos de coleta
    Route::get('/pontos/{ponto}', [PublicoPontoDeColetaController::class, 'show'])->name('pontos.show');

    // Consulta do perfil institucional da ONG
    Route::get('/ongs/{ong}', [PublicoOngController::class, 'show'])->name('ongs.show');
    Route::get('/ongs', [PublicoOngController::class, 'index'])->name('ongs.index');
});

/*
|--------------------------------------------------------------------------
| 3. Rotas do Perfil ONG (Área autenticada da instituição)
|--------------------------------------------------------------------------
*/
Route::prefix('ong')->name('ong.')->middleware(['auth', 'perfil:ong', 'exigir.troca.senha'])->group(function () {
    // Primeiro Acesso: Definição da nova senha definitiva
    Route::post('/primeiro-acesso/trocar-senha', [LoginController::class, 'trocarSenhaPrimeiroAcesso'])->name('primeiro-acesso.trocar-senha');

    // Dashboard da ONG
    Route::get('/dashboard', [OngDashboardController::class, 'index'])->name('dashboard');

    // Edição do perfil institucional da própria ONG
    Route::get('/perfil', [OngPerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [OngPerfilController::class, 'update'])->name('perfil.update');
    Route::post('/perfil/solicitar-alteracao', [OngPerfilController::class, 'solicitarAlteracao'])->name('perfil.solicitar');

    // Gerenciamento dos pontos de coleta da própria ONG (CRUD básico)
    Route::get('/pontos', [OngPontoDeColetaController::class, 'index'])->name('pontos.index');
    Route::get('/pontos/criar', [OngPontoDeColetaController::class, 'create'])->name('pontos.create');
    Route::post('/pontos', [OngPontoDeColetaController::class, 'store'])->name('pontos.store');
    Route::get('/pontos/{ponto}/editar', [OngPontoDeColetaController::class, 'edit'])->name('pontos.edit');
    Route::put('/pontos/{ponto}', [OngPontoDeColetaController::class, 'update'])->name('pontos.update');
    Route::patch('/pontos/{ponto}/status', [OngPontoDeColetaController::class, 'toggleStatus'])->name('pontos.toggleStatus');
    Route::delete('/pontos/{ponto}', [OngPontoDeColetaController::class, 'destroy'])->name('pontos.destroy');
});

/*
|--------------------------------------------------------------------------
| 4. Rotas do Perfil Administrador (Gestão geral do sistema)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'perfil:admin'])->group(function () {
    // Dashboard do Administrador
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Gerenciamento de ONGs cadastradas (CRUD Resource)
    Route::resource('ongs', AdminOngController::class)->except(['show']);

    // Alternar status ativo/inativo da ONG
    Route::patch('/ongs/{ong}/status', [AdminOngController::class, 'toggleStatus'])->name('ongs.toggleStatus');

    // Solicitações de alteração cadastral enviadas pelas ONGs
    Route::get('/solicitacoes', [AdminSolicitacaoAlteracaoController::class, 'index'])->name('solicitacoes.index');
    Route::patch('/solicitacoes/{solicitacao}/aprovar', [AdminSolicitacaoAlteracaoController::class, 'aprovar'])->name('solicitacoes.aprovar');
    Route::patch('/solicitacoes/{solicitacao}/recusar', [AdminSolicitacaoAlteracaoController::class, 'recusar'])->name('solicitacoes.recusar');
});
