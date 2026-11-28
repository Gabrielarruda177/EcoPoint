@extends('layouts.admin')

@section('titulo', 'Editar ONG')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/ongs-create.css') }}?v=1.2">
@endsection

@section('conteudo')
<div class="create-ong-container">
    <a href="{{ route('admin.ongs.index') }}" class="back-link">
        &larr; Voltar para lista de ONGs
    </a>

    <div class="create-ong-card">
        <div class="create-ong-header">
            <span class="badge badge-admin">Perfil: Administrador</span>
            <h1 class="create-ong-title">Editar ONG: {{ $ong->nome }}</h1>
            <p class="create-ong-subtitle">
                Atualize as informações institucionais ou as credenciais de acesso da organização.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert-errors">
                <div class="alert-errors-title">Corrija os erros encontrados:</div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.ongs.update', $ong) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h2 class="form-section-title">Dados da Instituição</h2>
                <p class="form-section-subtitle">Informações gerais sobre a organização parceira</p>

                <div class="form-group">
                    <label for="nome" class="form-label">
                        Nome da Instituição / ONG <span class="required-mark">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="nome" 
                        id="nome" 
                        class="form-control"
                        value="{{ old('nome', $ong->nome) }}" 
                        required 
                    >
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="cnpj" class="form-label">CNPJ (Opcional)</label>
                        <input 
                            type="text" 
                            name="cnpj" 
                            id="cnpj" 
                            class="form-control"
                            value="{{ old('cnpj', $ong->cnpj) }}" 
                            placeholder="00.000.000/0000-00"
                        >
                    </div>

                    <div class="form-group">
                        <label for="telefone" class="form-label">Telefone (Opcional)</label>
                        <input 
                            type="text" 
                            name="telefone" 
                            id="telefone" 
                            class="form-control"
                            value="{{ old('telefone', $ong->telefone) }}" 
                            placeholder="(11) 99999-9999"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="email_contato" class="form-label">E-mail de Contato Público (Opcional)</label>
                    <input 
                        type="email" 
                        name="email_contato" 
                        id="email_contato" 
                        class="form-control"
                        value="{{ old('email_contato', $ong->email_contato) }}" 
                        placeholder="contato@instituicao.org"
                    >
                </div>

                <div class="form-group">
                    <label for="descricao" class="form-label">Descrição (Opcional)</label>
                    <textarea 
                        name="descricao" 
                        id="descricao" 
                        rows="3" 
                        class="form-control"
                        placeholder="Breve resumo da missão e das atividades da ONG..."
                    >{{ old('descricao', $ong->descricao) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Logo / Imagem da Instituição</label>

                    @php
                        $logoAtual = $ong->logo ? asset('storage/' . $ong->logo) : null;
                    @endphp

                    <div class="img-upload-zone{{ $logoAtual ? ' has-image' : '' }}" id="imgUploadZone">
                        <input 
                            type="file" 
                            name="logo" 
                            id="logo" 
                            class="img-upload-input"
                            accept="image/png, image/jpeg, image/jpg, image/webp"
                        >

                        <div class="img-upload-placeholder" id="imgPlaceholder" style="{{ $logoAtual ? 'display:none' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                            </svg>
                            <span class="img-upload-title">Clique para selecionar uma logo</span>
                            <span class="img-upload-hint">PNG, JPG ou WEBP · até 2MB</span>
                        </div>

                        <div class="img-upload-preview" id="imgPreview" style="{{ $logoAtual ? '' : 'display:none' }}">
                            <img id="imgPreviewThumb" src="{{ $logoAtual ?? '' }}" alt="Logo {{ $ong->nome }}">
                            <div class="img-upload-overlay">
                                <span class="img-upload-change-label">Clique para trocar a logo</span>
                                <button type="button" class="img-upload-remove-btn" id="imgRemoveBtn" title="Remover logo">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    Remover
                                </button>
                            </div>
                        </div>
                    </div>

                    @if ($ong->logo)
                        <input type="checkbox" name="remover_logo" id="removerLogo" value="1" style="display:none">
                    @endif
                </div>
            </div>

            <hr class="form-divider">

            <div class="form-section">
                <h2 class="form-section-title">Localização da Sede</h2>
                <p class="form-section-subtitle">Endereço institucional e estado da organização</p>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="cep" class="form-label">CEP (Opcional)</label>
                        <input 
                            type="text" 
                            name="cep" 
                            id="cep" 
                            class="form-control"
                            value="{{ old('cep', $ong->cep) }}" 
                            placeholder="00000-000"
                        >
                    </div>

                    <div class="form-group">
                        <label for="estado" class="form-label">Estado / UF (Opcional)</label>
                        <input 
                            type="text" 
                            name="estado" 
                            id="estado" 
                            class="form-control"
                            value="{{ old('estado', $ong->estado) }}" 
                            placeholder="SP"
                            maxlength="2"
                        >
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="cidade" class="form-label">Cidade (Opcional)</label>
                        <input 
                            type="text" 
                            name="cidade" 
                            id="cidade" 
                            class="form-control"
                            value="{{ old('cidade', $ong->cidade) }}" 
                            placeholder="São Paulo"
                        >
                    </div>

                    <div class="form-group">
                        <label for="bairro" class="form-label">Bairro (Opcional)</label>
                        <input 
                            type="text" 
                            name="bairro" 
                            id="bairro" 
                            class="form-control"
                            value="{{ old('bairro', $ong->bairro) }}" 
                            placeholder="Centro"
                        >
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="endereco" class="form-label">Endereço / Logradouro (Opcional)</label>
                        <input 
                            type="text" 
                            name="endereco" 
                            id="endereco" 
                            class="form-control"
                            value="{{ old('endereco', $ong->endereco) }}" 
                            placeholder="Av. Paulista, Rua das Flores..."
                        >
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="numero" class="form-label">Número (Opcional)</label>
                        <input 
                            type="text" 
                            name="numero" 
                            id="numero" 
                            class="form-control"
                            value="{{ old('numero', $ong->numero) }}" 
                            placeholder="123 ou S/N"
                        >
                    </div>

                    <div class="form-group">
                        <label for="complemento" class="form-label">Complemento (Opcional)</label>
                        <input 
                            type="text" 
                            name="complemento" 
                            id="complemento" 
                            class="form-control"
                            value="{{ old('complemento', $ong->complemento) }}" 
                            placeholder="Sala 101, Bloco B"
                        >
                    </div>
                </div>
            </div>

            <hr class="form-divider">

            <div class="form-section">
                <h2 class="form-section-title">Acesso ao Sistema</h2>
                <p class="form-section-subtitle">Credenciais de autenticação da instituição</p>

                <div class="form-group">
                    <label for="email" class="form-label">
                        E-mail de Login <span class="required-mark">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        class="form-control"
                        value="{{ old('email', $ong->user->email ?? '') }}" 
                        required
                    >
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="senha" class="form-label">Nova Senha</label>
                        <input 
                            type="password" 
                            name="senha" 
                            id="senha" 
                            class="form-control"
                            placeholder="Deixe em branco para manter a atual"
                        >
                        <span class="form-hint">Preencha apenas caso deseje alterar a senha existente.</span>
                    </div>

                    <div class="form-group">
                        <label for="senha_confirmation" class="form-label">Confirmar Nova Senha</label>
                        <input 
                            type="password" 
                            name="senha_confirmation" 
                            id="senha_confirmation" 
                            class="form-control"
                            placeholder="Repita a nova senha"
                        >
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.ongs.index') }}" class="btn-cancel">
                    Cancelar
                </a>
                <button type="submit" class="btn-submit">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
    <script src="{{ asset('js/utils/form-helpers.js') }}?v=1.0"></script>
    <script>
        (function () {
            const zone = document.getElementById('imgUploadZone');
            const input = document.getElementById('logo');
            const placeholder = document.getElementById('imgPlaceholder');
            const preview = document.getElementById('imgPreview');
            const thumb = document.getElementById('imgPreviewThumb');
            const removeBtn = document.getElementById('imgRemoveBtn');
            const removerChk = document.getElementById('removerLogo');

            if (!zone || !input) return;

            zone.addEventListener('click', function (e) {
                if (e.target === removeBtn || removeBtn.contains(e.target)) return;
                input.click();
            });

            zone.addEventListener('dragover', function (e) {
                e.preventDefault();
                zone.classList.add('drag-over');
            });

            zone.addEventListener('dragleave', function () { zone.classList.remove('drag-over'); });

            zone.addEventListener('drop', function (e) {
                e.preventDefault();
                zone.classList.remove('drag-over');
                const file = e.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    input.files = e.dataTransfer.files;
                    setPreview(file);
                }
            });

            input.addEventListener('change', function () {
                if (this.files[0]) setPreview(this.files[0]);
            });

            removeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                input.value = '';
                thumb.src = '';
                preview.style.display = 'none';
                placeholder.style.display = '';
                zone.classList.remove('has-image');
                if (removerChk) removerChk.checked = true;
            });

            function setPreview(file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    thumb.src = e.target.result;
                    placeholder.style.display = 'none';
                    preview.style.display = '';
                    zone.classList.add('has-image');
                    if (removerChk) removerChk.checked = false;
                };
                reader.readAsDataURL(file);
            }
        })();
    </script>
@endsection
