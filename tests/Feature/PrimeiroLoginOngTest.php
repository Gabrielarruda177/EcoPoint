<?php

namespace Tests\Feature;

use App\Models\Ong;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PrimeiroLoginOngTest extends TestCase
{
    use RefreshDatabase;

    private function criarOngComUsuario(bool $precisaTrocarSenha = true, string $senha = 'SenhaTemp123'): array
    {
        $user = User::create([
            'name' => 'ONG Teste Primeiro Acesso',
            'email' => 'primeiro@ongteste.org',
            'password' => Hash::make($senha),
            'role' => 'ong',
            'precisa_trocar_senha' => $precisaTrocarSenha,
        ]);

        $ong = Ong::create([
            'user_id' => $user->id,
            'nome' => 'ONG Teste Primeiro Acesso',
            'cnpj' => '22.333.444/0001-55',
            'telefone' => '(11) 98888-7777',
            'email_contato' => 'contato@ongteste.org',
            'descricao' => 'ONG para testes de primeiro login.',
            'ativo' => true,
        ]);

        return [$user, $ong];
    }

    public function test_admin_cadastra_ong_com_flag_precisa_trocar_senha_ativa(): void
    {
        Mail::fake();

        $this->seed(AdminUserSeeder::class);
        $admin = User::where('email', 'admin@ecopoint.com')->first();

        $response = $this->actingAs($admin)->post(route('admin.ongs.store'), [
            'nome' => 'ONG Nova Esperança',
            'email' => 'nova@esperanca.org',
            'cnpj' => '33.444.555/0001-66',
            'telefone' => '(11) 96666-5555',
            'email_contato' => 'contato@esperanca.org',
            'descricao' => 'Descrição da ONG para teste.',
        ]);

        $response->assertRedirect(route('admin.ongs.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'nova@esperanca.org',
            'role' => 'ong',
            'precisa_trocar_senha' => true,
        ]);
    }

    public function test_ong_com_senha_temporaria_recebe_resposta_de_troca_no_login_via_json(): void
    {
        [$user] = $this->criarOngComUsuario(true, 'TempPass1234');

        $response = $this->postJson(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'TempPass1234',
            'perfil' => 'ong',
        ]);

        $response->assertOk()
            ->assertJsonFragment([
                'need_password_change' => true,
            ])
            ->assertJsonStructure([
                'need_password_change',
                'message',
                'csrf_token',
            ]);
    }

    public function test_ong_nao_consegue_acessar_dashboard_sem_trocar_senha(): void
    {
        [$user] = $this->criarOngComUsuario(true);

        $response = $this->actingAs($user)->get(route('ong.dashboard'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('warning');
    }

    public function test_ong_consegue_definir_nova_senha_e_desbloquear_acesso(): void
    {
        [$user] = $this->criarOngComUsuario(true, 'TempPass1234');

        $response = $this->actingAs($user)->postJson(route('ong.primeiro-acesso.trocar-senha'), [
            'nova_senha' => 'NovaSenhaForte@2026',
            'nova_senha_confirmation' => 'NovaSenhaForte@2026',
        ]);

        $response->assertOk()
            ->assertJsonFragment([
                'success' => true,
                'redirect_url' => route('ong.dashboard'),
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'precisa_trocar_senha' => false,
        ]);

        $user->refresh();
        $this->assertTrue(Hash::check('NovaSenhaForte@2026', $user->password));
    }

    public function test_nova_senha_fraca_e_rejeitada(): void
    {
        [$user] = $this->criarOngComUsuario(true);

        $response = $this->actingAs($user)->postJson(route('ong.primeiro-acesso.trocar-senha'), [
            'nova_senha' => '123',
            'nova_senha_confirmation' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nova_senha']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'precisa_trocar_senha' => true,
        ]);
    }

    public function test_apos_troca_proximos_logins_vao_direto_ao_dashboard(): void
    {
        [$user] = $this->criarOngComUsuario(false, 'SenhaDefinitiva123');

        $loginResponse = $this->postJson(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'SenhaDefinitiva123',
            'perfil' => 'ong',
        ]);

        $loginResponse->assertOk()
            ->assertJsonFragment([
                'profile_complete' => true,
                'redirect_url' => route('ong.dashboard'),
            ]);

        $dashboardResponse = $this->actingAs($user)->get(route('ong.dashboard'));
        $dashboardResponse->assertOk();
    }
}
