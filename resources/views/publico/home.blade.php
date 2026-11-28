@extends('layouts.app')

@section('titulo', 'Início')

@section('styles')
    <link href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/publico/home.css') }}?v=1.0">
@endsection

@section('conteudo')
    <section id="inicio">
        <div id="resume">
            <p id="p-back">
                <i class="fa-solid fa-seedling"></i>
                SEU LIVRO, NO PRÓXIMO PONTO
            </p>

            <h1 id="principal">
                Conecte seus livros ao 
                <span class="blue">próximo leitor</span>
                 com 
                <span class="green">EcoPoints.</span>
            </h1>

            <h2 id="subtitle">
                Encontre pontos de coleta próximos, apoie projetos comunitários de incentivo à leitura e dê vida nova a livros escolares, acadêmicos e apostilas.
            </h2>

            <div id="click">
                <a href="#local" id="a-back-blue">
                    <p>Localize um Ecoponto agora ↓</p>
                </a>

                <a href="#as-ongs" id="a-noback">
                    <p>Cadastrar minha ONG</p>
                </a>
            </div>

            <div id="add-info">
                <div class="block">
                    <h2 class="title">+14.800</h2>
                    <p class="subtitle">Livros em circulação</p>
                </div>
                <div class="block">
                    <h2 class="title">+5.9 Ton.</h2>
                    <p class="subtitle">Papel reciclado / reutilizado</p>
                </div>
                <div class="block">
                    <h2 class="title">100%</h2>
                    <p class="subtitle">Acesso comunitário livre</p>
                </div>
            </div>
        </div>

        <div id="simple-map">
            <p id="pin">📍 Rede Ativa em -Local</p>

            <h1 id="destaque">Ponto em Destaque:</h1>

            <p id="name-ecopoint">Ecoponto em - Arrecadação aberta para apostilas e manuais técnicos de tecnologia e gestão.<?php /*-Materiais-Aceitos*/ ?></p>

            <div id="resumed-map">
                <div id="map-simple"></div>
                <p>📍</p>
            </div>
            
            <a id="link" href="#" target="_blank">
                <p>Ver mais informações <i class="fa-solid fa-chevron-right"></i> </p>
            </a>
        </div>
    </section>

    <section id="local">
        <div id="title-group">
            <h2 id="min-title">MAPEAMENTO EM TEMPO REAL</h2>
            <h1 id="title">Localize aqui <br> o ponto mais perto de você</h1>
            <p id="subtitle">Busque pelo nome da rua, bairro ou selecione a ONG de sua preferência</p>
        </div>
        <div id="inputs">
            <div id="pesquisa">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="local" id="input-local" placeholder="Digite o seu endereço, bairro ou cidade">
                <button type="button" id="localizar">
                    <h3>Localizar</h3>
                </button>
            </div>

            <select id="filter-distance">
                <option value="all">Distância: Todos os Raios</option>
                <option value="2">Distância: Até 2km</option>
                <option value="5">Distância: Até 5km</option>
                <option value="10">Distância: Até 10km</option>
                <option value="25">Distância: Até 25km</option>
            </select>

            <select id="filter-ongs">
                <option value="all">Todas as ONGs</option>
                @foreach($ongs as $ong)
                    <option value="{{ $ong->id }}">{{ $ong->nome }}</option>
                @endforeach
            </select>



            <button id="btn-centralizar">
                <p>Recentralizar</p>
            </button>
        </div>
        <div id="map-area">
            <div id="map-local"></div>
            <div id="simple-desc">
                <h3 id="estado"> ● Aberto / Fechado agora</h3>

                <h2 id="nome-ecoponto">Ecoponto XXXXXX</h2>

                <div id="endereco" class="detalhes">
                    <i class="fa-solid fa-location-dot" style="font-size: 0.9rem;"></i>
                    <p id="endereco-ponto" class="p-detalhes">XXXXXXXXXXXXXXXXXXXXXXXXXXXX XXXXXXXXXXXXXXXXXX</p>
                </div>
                
                <div id="referencia" class="detalhes">
                    <i class="fa-regular fa-circle-dot" style="color: #272a29; background: none; border-radius: 50%;"></i>
                    <p id="referencia-ponto" class="p-detalhes"><span class="principal"> Referência: </span> XXXXXXXXXXXXXXXXXXXXXXXXXXXX XXXXXXXXXXXXXXXXXX</p>
                </div>

                <div id="hr-funcionamento" class="detalhes">
                    <i class="fa-regular fa-clock" style="-webkit-text-stroke: 0.2px currentColor;"></i>
                    <p id="hr-funcionamento-ponto" class="p-detalhes">XXXXXXXXXXXXXXXXXXXXXXXXX XXXXXXXXXXXXXXXXXXXXX</p>
                </div>

                <div id="telefone" class="detalhes">
                    <i class="fa-solid fa-phone"></i>
                    <p id="telefone-ponto" class="p-detalhes"><span class="principal">Telefone: </span>XXXXXXXXXXXXXXXXXXXXXX XXXXXXXXXXXXXXXX</p>
                </div>

                <div id="ong-responsavel">
                    <i class="fa-solid fa-building-columns"></i>
                    <p id="ong-ponto">ONG Responsável: XXXXXXXXXXXXXXX </p>
                </div>

                <button id="see-details">
                    <h3>Ver Detalhes Completos ></h3>
                </button>
            </div>
        </div>
    </section>

    <script>
        window.DADOS_BANCO = {
            pontos: @json($pontos),
            ongs: @json($ongs)
        };
    </script>
    <script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
    <script src="{{ asset('js/publico/home/home.js') }}"></script>


@endsection
