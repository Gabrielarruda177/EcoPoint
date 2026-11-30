@extends('layouts.app')

@section('titulo', 'Entrar no Sistema')
@section('semFooter', true)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}?v=5.0">
@endsection

@section('conteudo')
@php
    $isOngInicial = old('perfil', 'admin') === 'ong';
@endphp

<div class="login-stage {{ $isOngInicial ? 'ong-theme' : '' }}" id="loginStage">
    <div class="auth-wrapper {{ $isOngInicial ? 'ong-active' : '' }}" id="authWrapper">

        {{-- Seletor Mobile --}}
        <div class="mobile-switch-bar">
            <button type="button" class="mobile-switch-tab {{ !$isOngInicial ? 'active-admin' : '' }}" id="mobileTabAdmin" onclick="switchAuthMode('admin')">
                Administrador
            </button>
            <button type="button" class="mobile-switch-tab {{ $isOngInicial ? 'active-ong' : '' }}" id="mobileTabOng" onclick="switchAuthMode('ong')">
                ONG Parceira
            </button>
        </div>

        {{-- Cortina Diagonal --}}
        <div class="diagonal-curtain" aria-hidden="true"></div>

        {{-- Formulário Administrador --}}
        <div class="form-box admin-box">
            <div class="form-inner">
                <span class="login-badge-pill badge-pill-admin">Perfil: Administrador</span>
                <h1 class="login-title">Entrar no EcoPoint</h1>
                <p class="login-subtitle">
                    Acesso restrito para administração, cadastro de instituições e aprovação de solicitações.
                </p>

                @if (session('status') && !$isOngInicial)
                    <div class="login-alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any() && !$isOngInicial)
                    <div class="login-alert-error">
                        <ul class="login-alert-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <input type="hidden" name="perfil" value="admin">

                    <div class="login-form-group">
                        <label for="admin-email" class="login-label">E-mail de Acesso</label>
                        <div class="login-input-wrap">
                            <svg class="login-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <input
                                type="email"
                                name="email"
                                id="admin-email"
                                class="login-input"
                                value="{{ !$isOngInicial ? old('email') : '' }}"
                                required
                                placeholder="admin@ecopoint.com"
                            >
                        </div>
                    </div>

                    <div class="login-form-group">
                        <label for="admin-password" class="login-label">Senha</label>
                        <div class="login-input-wrap">
                            <svg class="login-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input
                                type="password"
                                name="password"
                                id="admin-password"
                                class="login-input login-input-has-toggle"
                                required
                                placeholder="••••••••"
                            >
                            <button type="button" class="login-password-toggle" onclick="togglePasswordVisibility('admin-password', this)" aria-label="Mostrar ou ocultar senha" title="Mostrar senha">
                                <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="login-remember">
                        <input type="checkbox" name="remember">
                        Lembrar-me neste dispositivo
                    </label>

                    <button type="submit" class="login-btn-submit">
                        Entrar como Administrador
                    </button>
                </form>

                <div class="quick-cred-card" onclick="preencherAcesso('admin', 'admin@ecopoint.com', 'admin123')">
                    <div class="quick-cred-info">
                        <strong>Acesso Rápido (Seeder)</strong>
                        <span>admin@ecopoint.com &middot; Senha: admin123</span>
                    </div>
                    <span class="quick-cred-action">Preencher &rarr;</span>
                </div>
            </div>
        </div>

        {{-- Boas-vindas Administrador --}}
        <div class="info-box admin-info">
            <a href="{{ route('publico.home') }}" class="info-logo-pill-2">
                <img src="{{ asset('img/logo-slogan-fundo-branco.png') }}" alt="EcoPoints" class="info-logo-img">
            </a>
            <h2 class="info-heading">Bem-vindo de volta!</h2>
            <p class="info-sub">
                Gerencie organizações parceiras, valide solicitações cadastrais e acompanhe a rede de coleta de livros em todo o país.
            </p>
            <button type="button" class="info-switch-btn" onclick="switchAuthMode('ong')">
                Sou uma ONG Parceira
            </button>
        </div>

        {{-- Boas-vindas ONG --}}
        <div class="info-box ong-info">
            <a href="{{ route('publico.home') }}" class="info-logo-pill">
                <img src="{{ asset('img/logo-principal-fundo-gradiente-escuro.png') }}" alt="EcoPoints" class="info-logo-img">
            </a>
            <h2 class="info-heading">Portal da Instituição</h2>
            <p class="info-sub">
                Acesse o painel da sua ONG para gerenciar pontos de coleta, visualizar métricas operacionais e atualizar seus canais de contato.
            </p>
            <button type="button" class="info-switch-btn" onclick="switchAuthMode('admin')">
                Acessar como Administrador
            </button>
        </div>

        {{-- Formulário ONG Parceira --}}
        <div class="form-box ong-box">
            <div class="form-inner">
                <span class="login-badge-pill badge-pill-ong">Perfil: Instituição Parceira</span>
                <h1 class="login-title">Entrar no EcoPoint</h1>
                <p class="login-subtitle">
                    Acesso institucional para gerenciar pontos de coleta e dados da sua organização.
                </p>

                @if (session('status') && $isOngInicial)
                    <div class="login-alert-success">{{ session('status') }}</div>
                @endif

                @if (session('warning'))
                    <div class="login-alert-warning">{{ session('warning') }}</div>
                @endif

                @if ($errors->any() && $isOngInicial)
                    <div class="login-alert-error">
                        <ul class="login-alert-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="ong-login-error" class="login-alert-error" style="display: none;"></div>

                <div id="ong-first-access-banner" class="login-first-access-banner" style="display: none;">
                    <svg class="first-access-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <div>
                        <strong>Primeiro acesso detectado</strong>
                        <p id="ong-first-access-msg">Para sua segurança, defina uma nova senha definitiva antes de acessar o painel.</p>
                    </div>
                </div>

                <form id="ong-login-form" action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <input type="hidden" name="perfil" value="ong">

                    <div id="ong-login-fields" class="ong-fields-transition">
                        <div class="login-form-group">
                            <label for="ong-email" class="login-label">E-mail Institucional</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                                <input
                                    type="email"
                                    name="email"
                                    id="ong-email"
                                    class="login-input"
                                    value="{{ $isOngInicial ? old('email') : '' }}"
                                    required
                                    placeholder="ong@ecopoint.com"
                                >
                            </div>
                        </div>

                        <div class="login-form-group">
                            <label for="ong-password" class="login-label">Senha</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input
                                    type="password"
                                    name="password"
                                    id="ong-password"
                                    class="login-input login-input-has-toggle"
                                    required
                                    placeholder="••••••••"
                                >
                                <button type="button" class="login-password-toggle" onclick="togglePasswordVisibility('ong-password', this)" aria-label="Mostrar ou ocultar senha" title="Mostrar senha">
                                    <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                        <line x1="1" y1="1" x2="23" y2="23"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="ong-new-password-fields" class="ong-fields-transition" style="display: none;">
                        <div class="login-form-group">
                            <label for="ong-nova-senha" class="login-label">Nova Senha (mín. 8 caracteres)</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input
                                    type="password"
                                    name="nova_senha"
                                    id="ong-nova-senha"
                                    class="login-input login-input-has-toggle"
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Mínimo 8 caracteres"
                                >
                                <button type="button" class="login-password-toggle" onclick="togglePasswordVisibility('ong-nova-senha', this)" aria-label="Mostrar ou ocultar senha" title="Mostrar senha">
                                    <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                        <line x1="1" y1="1" x2="23" y2="23"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="login-form-group">
                            <label for="ong-nova-senha-confirm" class="login-label">Confirmar Nova Senha</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input
                                    type="password"
                                    name="nova_senha_confirmation"
                                    id="ong-nova-senha-confirm"
                                    class="login-input login-input-has-toggle"
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Repita a nova senha"
                                >
                                <button type="button" class="login-password-toggle" onclick="togglePasswordVisibility('ong-nova-senha-confirm', this)" aria-label="Mostrar ou ocultar senha" title="Mostrar senha">
                                    <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                        <line x1="1" y1="1" x2="23" y2="23"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <label id="ong-remember-wrap" class="login-remember">
                        <input type="checkbox" name="remember" id="ong-remember">
                        Lembrar-me neste dispositivo
                    </label>

                    <button type="submit" id="ong-submit-btn" class="login-btn-submit login-btn-ong">
                        Entrar como ONG
                    </button>
                </form>

                <div id="ong-quick-cred" class="quick-cred-card" onclick="preencherAcesso('ong', 'ong@ecopoint.com', 'ong123')">
                    <div class="quick-cred-info">
                        <strong>Acesso Rápido (Seeder)</strong>
                        <span>ong@ecopoint.com &middot; Senha: ong123</span>
                    </div>
                    <span class="quick-cred-action">Preencher &rarr;</span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function switchAuthMode(mode) {
        const wrapper = document.getElementById('authWrapper');
        const stage = document.getElementById('loginStage');
        const tabAdmin = document.getElementById('mobileTabAdmin');
        const tabOng = document.getElementById('mobileTabOng');

        if (mode === 'ong') {
            wrapper.classList.add('ong-active');
            stage.classList.add('ong-theme');
            document.body.classList.add('login-ong-theme');
            if (tabAdmin) tabAdmin.className = 'mobile-switch-tab';
            if (tabOng) tabOng.className = 'mobile-switch-tab active-ong';
        } else {
            wrapper.classList.remove('ong-active');
            stage.classList.remove('ong-theme');
            document.body.classList.remove('login-ong-theme');
            if (tabAdmin) tabAdmin.className = 'mobile-switch-tab active-admin';
            if (tabOng) tabOng.className = 'mobile-switch-tab';
        }
    }

    @if ($isOngInicial)
        document.body.classList.add('login-ong-theme');
    @endif

    function preencherAcesso(perfil, email, senha) {
        switchAuthMode(perfil);
        if (perfil === 'ong') {
            document.getElementById('ong-email').value = email;
            document.getElementById('ong-password').value = senha;
        } else {
            document.getElementById('admin-email').value = email;
            document.getElementById('admin-password').value = senha;
        }
    }

    function togglePasswordVisibility(inputId, button) {
        const input = document.getElementById(inputId);
        if (!input || !button) {
            return;
        }

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        button.title = isPassword ? 'Ocultar senha' : 'Mostrar senha';

        const eyeOpen = button.querySelector('.icon-eye-open');
        const eyeOff = button.querySelector('.icon-eye-off');
        if (eyeOpen && eyeOff) {
            eyeOpen.style.display = isPassword ? 'none' : '';
            eyeOff.style.display = isPassword ? '' : 'none';
        }
    }

    (function () {
        const ongForm = document.getElementById('ong-login-form');
        if (!ongForm) {
            return;
        }

        const errorBox = document.getElementById('ong-login-error');
        const loginFields = document.getElementById('ong-login-fields');
        const newPasswordFields = document.getElementById('ong-new-password-fields');
        const firstAccessBanner = document.getElementById('ong-first-access-banner');
        const firstAccessMsg = document.getElementById('ong-first-access-msg');
        const rememberWrap = document.getElementById('ong-remember-wrap');
        const quickCred = document.getElementById('ong-quick-cred');
        const submitBtn = document.getElementById('ong-submit-btn');

        const emailInput = document.getElementById('ong-email');
        const passwordInput = document.getElementById('ong-password');
        const rememberInput = document.getElementById('ong-remember');
        const novaSenhaInput = document.getElementById('ong-nova-senha');
        const novaSenhaConfirmInput = document.getElementById('ong-nova-senha-confirm');

        let isFirstAccessMode = false;

        function getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta && meta.content) {
                return meta.content;
            }
            const hiddenToken = ongForm.querySelector('input[name="_token"]');
            return hiddenToken ? hiddenToken.value : '';
        }

        function setCsrfToken(token) {
            if (!token) {
                return;
            }
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) {
                meta.content = token;
            }
            const hiddenToken = ongForm.querySelector('input[name="_token"]');
            if (hiddenToken) {
                hiddenToken.value = token;
            }
        }

        function showError(messages) {
            const list = Array.isArray(messages) ? messages : [messages];
            errorBox.innerHTML = '';
            if (list.length === 1) {
                errorBox.textContent = list[0];
            } else {
                const ul = document.createElement('ul');
                ul.className = 'login-alert-list';
                list.forEach(function (msg) {
                    const li = document.createElement('li');
                    li.textContent = msg;
                    ul.appendChild(li);
                });
                errorBox.appendChild(ul);
            }
            errorBox.style.display = 'block';
        }

        function hideError() {
            errorBox.style.display = 'none';
            errorBox.innerHTML = '';
        }

        function extractErrors(data, fallback) {
            if (data && data.errors) {
                const msgs = [];
                Object.values(data.errors).forEach(function (arr) {
                    if (Array.isArray(arr)) {
                        arr.forEach(function (m) { msgs.push(m); });
                    }
                });
                if (msgs.length > 0) {
                    return msgs;
                }
            }
            if (data && data.message) {
                return [data.message];
            }
            return [fallback];
        }

        function enterFirstAccessMode(message, newToken) {
            isFirstAccessMode = true;
            setCsrfToken(newToken);

            if (message && firstAccessMsg) {
                firstAccessMsg.textContent = message;
            }

            loginFields.style.display = 'none';
            if (rememberWrap) {
                rememberWrap.style.display = 'none';
            }
            if (quickCred) {
                quickCred.style.display = 'none';
            }

            emailInput.removeAttribute('required');
            passwordInput.removeAttribute('required');
            emailInput.disabled = true;
            passwordInput.disabled = true;

            firstAccessBanner.style.display = 'flex';
            newPasswordFields.style.display = 'block';
            novaSenhaInput.setAttribute('required', 'required');
            novaSenhaConfirmInput.setAttribute('required', 'required');

            submitBtn.textContent = 'Salvar Nova Senha e Acessar';
            novaSenhaInput.focus();
        }

        ongForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            hideError();

            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = isFirstAccessMode ? 'Salvando...' : 'Entrando...';

            try {
                if (!isFirstAccessMode) {
                    const response = await fetch('{{ route("login.attempt") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                        },
                        body: JSON.stringify({
                            email: emailInput.value,
                            password: passwordInput.value,
                            remember: rememberInput ? rememberInput.checked : false,
                            perfil: 'ong',
                        }),
                    });

                    const data = await response.json().catch(function () { return {}; });

                    if (response.ok && data.need_password_change) {
                        enterFirstAccessMode(data.message, data.csrf_token);
                        submitBtn.disabled = false;
                        return;
                    }

                    if (response.ok && data.profile_complete && data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }

                    showError(extractErrors(data, 'Não foi possível realizar o login. Verifique suas credenciais.'));
                } else {
                    const response = await fetch('{{ route("ong.primeiro-acesso.trocar-senha") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                        },
                        body: JSON.stringify({
                            nova_senha: novaSenhaInput.value,
                            nova_senha_confirmation: novaSenhaConfirmInput.value,
                        }),
                    });

                    const data = await response.json().catch(function () { return {}; });

                    if (response.ok && data.success && data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }

                    showError(extractErrors(data, 'Não foi possível alterar a senha. Tente novamente.'));
                }
            } catch (err) {
                showError('Erro de conexão com o servidor. Tente novamente.');
            }

            submitBtn.disabled = false;
            submitBtn.textContent = isFirstAccessMode ? 'Salvar Nova Senha e Acessar' : originalText;
        });
    })();
</script>
@endsection
