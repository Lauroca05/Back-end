<?php
$vitoriososFile = __DIR__ . '/vitoriosos.json';
$vitoriosos = file_exists($vitoriososFile) ? (json_decode(file_get_contents($vitoriososFile), true) ?? []) : [];

$patrociniosFile = __DIR__ . '/patrocinios.json';
if (file_exists($patrociniosFile)) {
    $patrocinios = json_decode(file_get_contents($patrociniosFile), true) ?? [];
} else {
    $patrocinios = [];
    file_put_contents($patrociniosFile, json_encode([], JSON_PRETTY_PRINT), LOCK_EX);
}

// Cultura bizarra e grotesca da Capital (como retratada nos livros)
$extravagancias = [
    [
        'titulo' => 'Cirurgias Extremas & Mutação Estética',
        'tag'    => 'MODA DA ALTA SOCIEDADE',
        'desc'   => 'Cidadãos tingem a pele de verde-limão, magenta ou dourado metálico, implantam bigodes felinos (como Tigris), tatuagens brilhantes e joias incrustadas diretamente no rosto para parecerem exóticos enquanto assistem crianças lutarem até a morte.'
    ],
    [
        'titulo' => 'Banquetes de Gula e Líquido Emético',
        'tag'    => 'DECADÊNCIA ALIMENTAR',
        'desc'   => 'Enquanto os distritos morrem de fome e dependem de tésseras, as festas da Capital servem dezenas de pratos exóticos acompanhados de taças de um líquido especial para provocar vômito — permitindo que os convidados esvaziem o estômago e continuem comendo sem parar.'
    ],
    [
        'titulo' => 'Aposta, Futilidade e Sadismo Televisivo',
        'tag'    => 'ENTRETENIMENTO ESTATAL',
        'desc'   => 'Para a elite da Capital, os Jogos Vorazes não são uma tragédia, mas um reality show glamoroso. Espectadores choram por cortes de cabelo e figurinos de Cinna enquanto apostam fortunas sobre qual adolescente de 12 anos será decapitado primeiro.'
    ],
    [
        'titulo' => 'Os Avox: Línguas Cortadas em Silêncio',
        'tag'    => 'CASTIGO E SERVIDÃO',
        'desc'   => 'Qualquer cidadão ou rebelde considerado traidor tem a língua amputada e é condenado a servir eternamente nos subsolos e salões da Capital sem jamais poder falar ou pedir ajuda.'
    ]
];

// Características detalhadas das Arenas dos livros
$arenas = [
    [
        'edicao'   => '1ª à 9ª Edição',
        'nome'     => 'O Antigo Anfiteatro da Capital',
        'bioma'    => 'Ruínas de concreto, arquibancadas destruídas e túneis subterrâneos',
        'horrores' => 'Sem clima controlado ou alta tecnologia: tributos eram trancados em uma arena de gladiadores em ruínas com armas simples espalhadas no centro.'
    ],
    [
        'edicao'   => '10ª Edição (Lucy Gray Baird)',
        'nome'     => 'Anfiteatro Bombardeado + Túneis',
        'bioma'    => 'Arena fechada com escombros abertos após atentado rebelde',
        'horrores' => 'Introdução dos drones de entrega (muitas vezes defeituosos) e das cobras-arco-íris geneticamente modificadas pela Dra. Gaul, programadas para atacar qualquer pessoa cujo cheiro não conhecessem.'
    ],
    [
        'edicao'   => '50ª Edição — 2º Massacre (Haymitch)',
        'nome'     => 'O Paraíso Venenoso',
        'bioma'    => 'Campina florida de beleza hipnotizante, floresta e montanha nevada ao longe',
        'horrores' => 'Tudo o que parecia belo era letal: água e frutas envenenadas, esquilos carnívoros dourados, borboletas com ferrões tóxicos, um vulcão em erupção e um abismo cercado por um campo de força que rebatia objetos.'
    ],
    [
        'edicao'   => '70ª Edição (Annie Cresta)',
        'nome'     => 'O Vale da Barragem',
        'bioma'    => 'Terreno acidentado dominado por uma imensa represa artificial',
        'horrores' => 'Um terremoto provocado pelos Idealizadores rompeu a barragem no clímax dos Jogos, inundando toda a arena e afogando todos os sobreviventes incapazes de nadar por dias.'
    ],
    [
        'edicao'   => '71ª Edição (Johanna Mason)',
        'nome'     => 'A Floresta Sombria',
        'bioma'    => 'Mata fechada e densa de baixa visibilidade',
        'horrores' => 'Terreno ideal para emboscadas brutais; Johanna explorou a mata fingindo covardia até massacrar os finalistas com machados.'
    ],
    [
        'edicao'   => '74ª Edição (Katniss & Peeta)',
        'nome'     => 'Vale Temperado & Lago da Cornucópia',
        'bioma'    => 'Floresta de pinheiros, riachos, cavernas rochosas e planície aberta',
        'horrores' => 'Incêndios florestais disparados por bolas de fogo artificiais, vespas teleguiadas (veneno alucinógeno mortal) e os Bestantes Lobos criados com o DNA e os olhos dos tributos mortos.'
    ],
    [
        'edicao'   => '75ª Edição — 3º Massacre Quaternário',
        'nome'     => 'A Arena do Relógio',
        'bioma'    => 'Ilha circular dividida em 12 fatias de selva tropical ao redor de um lago salgado',
        'horrores' => 'A cada hora, um horror diferente atingia uma fatia específica: raios, chuva de sangue quente, névoa ácida que derrete nervos, macacos mutantes, gaios-tagarelas imitando gritos de entes queridos e uma onda gigante.'
    ]
];

$distritos = [
    ['num' => 1,  'nome' => 'Artigos de Luxo',   'desc' => 'Joias, perfumes e artigos finos destinados exclusivamente à vaidade da elite da Capital.'],
    ['num' => 2,  'nome' => 'Alvenaria e Defesa','desc' => 'Extração de pedra, fabricação de armas e treinamento dos Pacificadores de Panem.'],
    ['num' => 3,  'nome' => 'Tecnologia',        'desc' => 'Eletrônicos, dispositivos de vigilância e sistemas de controle das arenas.'],
    ['num' => 4,  'nome' => 'Pesca',             'desc' => 'Abastecimento marítimo, redes, tridentes e frutos do mar para os banquetes da Capital.'],
    ['num' => 5,  'nome' => 'Energia',           'desc' => 'Geração hidrelétrica e abastecimento energético de toda a nação de Panem.'],
    ['num' => 6,  'nome' => 'Transporte',        'desc' => 'Malha ferroviária de alta velocidade, aerobarcos e logística nacional.'],
    ['num' => 7,  'nome' => 'Madeira e Papel',   'desc' => 'Extração florestal, mobiliário e fornecimento de papel para o Ministério.'],
    ['num' => 8,  'nome' => 'Têxtil',            'desc' => 'Produção de tecidos e uniformes oficiais dos Pacificadores.'],
    ['num' => 9,  'nome' => 'Grãos',             'desc' => 'Cultivo de cereais e produção de farinha para o sustento da Capital.'],
    ['num' => 10, 'nome' => 'Pecuária',          'desc' => 'Criação de gado e fornecimento de carnes nobres para os banquetes oficiais.'],
    ['num' => 11, 'nome' => 'Agricultura',       'desc' => 'Pomares, hortaliças e colheitas sob vigilância brutal e fome constante dos trabalhadores.'],
    ['num' => 12, 'nome' => 'Mineração de Carvão','desc' => 'Extração subterrânea de carvão nas montanhas Apalaches em meio à miséria extrema.'],
    ['num' => 13, 'nome' => 'Grafite / Quarentena','desc' => 'EXTINTO NOS DIAS ESCUROS. Zona radiativa inabitável sob bloqueio permanente da Capital.']
];

$cronologia = [
    ['marco' => 'Dias Escuros & Tratado da Traição', 'data' => 'Ano 0', 'texto' => 'Após a rebelião dos 13 distritos e a suposta destruição do Distrito 13, a Capital impôs os Jogos Vorazes como penitência eterna.'],
    ['marco' => '1ª Edição dos Jogos Vorazes', 'data' => 'Ano 1', 'texto' => 'Estreia dos Jogos no antigo anfiteatro da Capital com 24 jovens jogados para lutar sem mentores ou patrocinadores.'],
    ['marco' => '10ª Edição — Era dos Mentores', 'data' => 'Ano 10', 'texto' => 'Introdução de apostas, mentores e drones. Vitória de Lucy Gray Baird (Distrito 12), apagada dos arquivos públicos pelo futuro Presidente Snow.'],
    ['marco' => '25ª Edição — 1º Massacre Quaternário', 'data' => 'Ano 25', 'texto' => 'Os próprios cidadãos de cada distrito foram forçados a votar para escolher quais crianças enviariam para a morte.'],
    ['marco' => '50ª Edição — 2º Massacre Quaternário', 'data' => 'Ano 50', 'texto' => 'O dobro de tributos (48 jovens). Haymitch Abernathy (Distrito 12) venceu usando o campo de força do abismo.'],
    ['marco' => '74ª Edição — Vitória Dupla', 'data' => 'Ano 74', 'texto' => 'Katniss Everdeen e Peeta Mellark (Distrito 12) forçaram a Capital a aceitar dois vitoriosos com as amoras-cadeado.'],
    ['marco' => '75ª Edição — 3º Massacre Quaternário', 'data' => 'Ano 75', 'texto' => 'Tributos ceifados entre os vitoriosos existentes na Arena do Relógio; destruída por Katniss ao disparar uma flecha eletrizada na cúpula.']
];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ministério da Informação de Panem | A Glória & Excesso da Capital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800;900&family=Montserrat:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="tema-capital">

    <div class="barra-transmissao">
        <span class="indicador-vivo">● TRANSMISSÃO OBRIGATÓRIA EM TODOS OS DISTRITOS</span>
        <span class="lema-topo">PANEM HOJE • PANEM AMANHÃ • PANEM PARA SEMPRE</span>
        <button id="btn-interferencia" class="btn-tordo" title="Frequência Clandestina">
            Sinal Pirata [D-13]
        </button>
    </div>

    <header class="hero-capital">
        <div class="brasao-container">
            <svg class="brasao-svg" viewBox="0 0 120 120" aria-hidden="true">
                <circle cx="60" cy="60" r="54" fill="none" stroke="currentColor" stroke-width="2" />
                <circle cx="60" cy="60" r="46" fill="none" stroke="currentColor" stroke-width="1"
                    stroke-dasharray="4 3" />
                <polygon points="60,16 74,48 108,48 80,68 90,100 60,80 30,100 40,68 12,48 46,48" fill="none"
                    stroke="currentColor" stroke-width="2" />
                <circle cx="60" cy="60" r="12" fill="currentColor" />
            </svg>
        </div>
        <p class="subtitulo-ministerio">MINISTÉRIO DA INFORMAÇÃO, MODA E JOGOS VORAZES</p>
        <h1 id="titulo-principal">A GLÓRIA DE PANEM</h1>
        <p class="descricao-hero">
            Onde o luxo grotesco, os banquetes intermináveis e a engenharia mortal das Arenas celebram a submissão
            eterna dos 12 Distritos.
        </p>

        <nav class="nav-capital">
            <a href="#sociedade">Extravagância & Crueldade</a>
            <a href="#arenas">As Arenas Mortais</a>
            <a href="#vitoriosos">Vitoriosos & Fotos (<?= count($vitoriosos) ?>)</a>
            <a href="#cronologia">Cronologia</a>
            <a href="#patrocinio">Patrocínios</a>
        </nav>
    </header>

    <main class="container">

        <!-- Seção 1: O Grotesco e Extravagante da Capital -->
        <section id="sociedade" class="secao">
            <div class="cabecalho-secao">
                <span class="etiqueta">CULTURA E DECADÊNCIA DA ELITE</span>
                <h2>O Espetáculo Bizarro da Capital</h2>
                <p>Por trás das perucas neon, peles tingidas e taças de cristal, esconde-se a crueldade
                    institucionalizada de Panem.</p>
            </div>
            <div class="grid-extravagancia">
                <?php foreach ($extravagancias as $item): ?>
                <article class="card-extravagante">
                    <span class="tag-neon"><?= htmlspecialchars($item['tag']) ?></span>
                    <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                    <p><?= htmlspecialchars($item['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Seção 2: Características das Arenas -->
        <section id="arenas" class="secao">
            <div class="cabecalho-secao">
                <span class="etiqueta">ENGENHARIA DOS IDEALIZADORES</span>
                <h2>Características das Arenas Conhecidas</h2>
                <p>Cada arena é construída como uma máquina de tortura personalizada com clima manipulado e mutações
                    genéticas (Bestantes).</p>
            </div>
            <div class="grid-arenas">
                <?php foreach ($arenas as $arena): ?>
                <article class="card-arena">
                    <div class="arena-edicao"><?= htmlspecialchars($arena['edicao']) ?></div>
                    <h3><?= htmlspecialchars($arena['nome']) ?></h3>
                    <p class="arena-bioma"><strong>Bioma:</strong> <?= htmlspecialchars($arena['bioma']) ?></p>
                    <p class="arena-horrores"><strong>Armadilhas & Bestantes:</strong>
                        <?= htmlspecialchars($arena['horrores']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Seção 3: Mural dos Vitoriosos + Upload de Fotos -->
        <section id="vitoriosos" class="secao">
            <div class="cabecalho-secao">
                <span class="etiqueta">ARQUIVO VISUAL DE TRIBUTOS</span>
                <h2>Mural dos Vitoriosos Conhecidos</h2>
                <p>Adicione retratos oficiais aos tributos abaixo ou filtre por distrito e participação no 3º Massacre
                    Quaternário.</p>
            </div>

            <!-- Painel Rápido para Adicionar Foto de Tributo -->
            <div class="painel-upload">
                <form id="form-upload-foto" enctype="multipart/form-data">
                    <div class="upload-grupo">
                        <label for="upload-tributo"><strong>Anexar Foto ao Dossiê:</strong></label>
                        <select id="upload-tributo" name="tributo_id" required>
                            <option value="">Escolha o vitorioso...</option>
                            <?php foreach ($vitoriosos as $v): ?>
                            <option value="<?= htmlspecialchars($v['id']) ?>">
                                <?= htmlspecialchars($v['nome']) ?> (Distrito <?= (int)$v['distrito'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="file" id="upload-arquivo" name="foto" accept="image/jpeg,image/png,image/webp"
                            required>
                        <button type="submit" class="btn-upload">Salvar Foto</button>
                    </div>
                    <span id="feedback-upload" class="feedback-msg"></span>
                </form>
            </div>

            <!-- Filtros -->
            <div class="filtros-barra">
                <input type="text" id="busca-vitorioso" placeholder="Buscar vitorioso por nome ou estratégia...">
                <select id="filtro-distrito">
                    <option value="todos">Todos os Distritos</option>
                    <?php for ($d = 1; $d <= 12; $d++): ?>
                    <option value="<?= $d ?>">Distrito <?= $d ?></option>
                    <?php endfor; ?>
                </select>
                <label class="checkbox-massacre">
                    <input type="checkbox" id="filtro-massacre">
                    <span>Apenas 3º Massacre (75ª Edição)</span>
                </label>
            </div>

            <!-- Cards dos Vitoriosos -->
            <div class="grid-vitoriosos" id="grid-vitoriosos">
                <?php foreach ($vitoriosos as $v): ?>
                <?php $foto = !empty($v['foto']) ? $v['foto'] : ''; ?>
                <article class="card-vitorioso" id="card-<?= htmlspecialchars($v['id']) ?>"
                    data-distrito="<?= (int)$v['distrito'] ?>" data-massacre="<?= $v['massacre_75'] ? '1' : '0' ?>"
                    data-nome="<?= htmlspecialchars(mb_strtolower($v['nome'] . ' ' . $v['arma_estrategia'])) ?>"
                    data-json="<?= htmlspecialchars(json_encode($v, JSON_UNESCAPED_UNICODE)) ?>">
                    <div class="card-foto-wrapper">
                        <img src="<?= htmlspecialchars($foto) ?>" alt="Retrato de <?= htmlspecialchars($v['nome']) ?>"
                            class="card-foto" style="<?= $foto !== '' ? 'display:block;' : 'display:none;' ?>"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="foto-placeholder" style="<?= $foto !== '' ? 'display:none;' : 'display:flex;' ?>">
                            <span>SEM RETRATO ARQUIVADO<br>DISTRITO <?= (int)$v['distrito'] ?></span>
                        </div>
                    </div>

                    <div class="card-topo">
                        <span class="badge-distrito">DISTRITO <?= (int)$v['distrito'] ?></span>
                        <span class="badge-edicao"><?= htmlspecialchars($v['edicao']) ?></span>
                    </div>
                    <h3><?= htmlspecialchars($v['nome']) ?></h3>
                    <p class="arma-texto"><strong>Especialidade:</strong> <?= htmlspecialchars($v['arma_estrategia']) ?>
                    </p>
                    <p class="resumo-feito"><?= htmlspecialchars($v['feito']) ?></p>
                    <div class="card-rodape">
                        <span class="status-tag"><?= htmlspecialchars($v['status']) ?></span>
                        <button type="button" class="btn-detalhes">Abrir Dossiê</button>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Seção 4: Cronologia & Distritos -->
        <section id="cronologia" class="secao">
            <div class="cabecalho-secao">
                <span class="etiqueta">REGISTRO DO TRATADO DA TRAIÇÃO</span>
                <h2>Cronologia Histórica de Panem</h2>
            </div>
            <div class="linha-tempo">
                <?php foreach ($cronologia as $evento): ?>
                <article class="item-tempo">
                    <div class="data-marco"><?= htmlspecialchars($evento['data']) ?></div>
                    <h3><?= htmlspecialchars($evento['marco']) ?></h3>
                    <p><?= htmlspecialchars($evento['texto']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="distritos" class="secao">
            <div class="cabecalho-secao">
                <span class="etiqueta">SUBJUGAÇÃO TERRITORIAL</span>
                <h2>Os 12 Distritos e a Zona Extinta</h2>
            </div>
            <div class="grid-distritos">
                <?php foreach ($distritos as $dist): ?>
                <div class="card-distrito <?= $dist['num'] === 13 ? 'distrito-quarentena' : '' ?>">
                    <div class="num-distrito">
                        <?= $dist['num'] === 13 ? 'D-13' : 'D-' . str_pad((string)$dist['num'], 2, '0', STR_PAD_LEFT) ?>
                    </div>
                    <h3><?= htmlspecialchars($dist['nome']) ?></h3>
                    <p><?= htmlspecialchars($dist['desc']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Seção 5: Central de Patrocínio -->
        <section id="patrocinio" class="secao">
            <div class="cabecalho-secao">
                <span class="etiqueta">SHOW DE CAESAR FLICKERMAN</span>
                <h2>Central de Patrocínio e Apostas</h2>
                <p>Envie paraquedas prateados para seu tributo favorito e exiba seu nome nos telões da Capital.</p>
            </div>

            <div class="painel-patrocinio">
                <form id="form-patrocinio" class="form-capital">
                    <label>
                        <span>Nome do Cidadão da Capital *</span>
                        <input type="text" name="cidadao" required placeholder="Ex: Effie Trinket">
                    </label>

                    <label>
                        <span>Tributo Destinatário *</span>
                        <select name="tributo" required>
                            <option value="">Selecione um tributo...</option>
                            <?php foreach ($vitoriosos as $v): ?>
                            <option value="<?= htmlspecialchars($v['nome'] . ' (Distrito ' . $v['distrito'] . ')') ?>">
                                <?= htmlspecialchars($v['nome'] . ' — Distrito ' . $v['distrito']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label>
                        <span>Suprimento Autorizado *</span>
                        <select name="item" required>
                            <option value="Frasco de Água Purificada">Frasco de Água Purificada</option>
                            <option value="Unguento Medicinal Avançado">Unguento Medicinal Avançado</option>
                            <option value="Pão Quente da Capital">Pão Quente da Capital</option>
                            <option value="Fio Metálico Condutor">Fio Metálico Condutor</option>
                            <option value="Tridente de Liga Dourada">Tridente de Liga Dourada</option>
                        </select>
                    </label>

                    <label>
                        <span>Mensagem Oficial de Paraquedas</span>
                        <input type="text" name="mensagem" maxlength="160"
                            placeholder="Que a sorte esteja sempre a seu favor!">
                    </label>

                    <button type="submit" class="btn-enviar-capital">Autorizar Envio na Arena</button>
                    <div id="feedback-patrocinio" class="feedback-msg" role="status"></div>
                </form>

                <div class="feed-patrocinios">
                    <h3>Transmissões Recentes na Arena</h3>
                    <div id="lista-patrocinios" class="lista-feed">
                        <?php foreach ($patrocinios as $p): ?>
                        <div class="item-feed">
                            <div class="feed-topo">
                                <strong><?= htmlspecialchars($p['cidadão']) ?></strong>
                                <span><?= htmlspecialchars($p['id']) ?></span>
                            </div>
                            <p class="feed-destino">Enviou <strong><?= htmlspecialchars($p['item']) ?></strong> para
                                <em><?= htmlspecialchars($p['tributo']) ?></em></p>
                            <blockquote>“<?= htmlspecialchars($p['mensagem']) ?>”</blockquote>
                            <small><?= htmlspecialchars($p['data']) ?></small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Modal de Dossiê -->
    <div id="modal-dossie" class="modal-overlay" aria-hidden="true">
        <div class="modal-conteudo">
            <button id="fechar-modal" class="btn-fechar" aria-label="Fechar dossiê">×</button>
            <img id="modal-foto" class="modal-foto" src="" alt="" style="display:none;">
            <span id="modal-distrito" class="badge-distrito"></span>
            <h2 id="modal-nome"></h2>
            <p id="modal-edicao" class="modal-sub"></p>
            <hr class="divisor-ouro">
            <p><strong>Status Oficial:</strong> <span id="modal-status"></span></p>
            <p><strong>Especialidade / Armamento:</strong> <span id="modal-arma"></span></p>
            <p class="modal-texto" id="modal-feito"></p>
        </div>
    </div>

    <footer class="rodape-capital">
        <p>© Ministério da Informação de Panem — O espetáculo nunca pode parar.</p>
        <small>Lembrete cívico: Desobedecer a Capital resulta em execução pública ou servidão Avox.</small>
    </footer>

    <script src="script.js"></script>
</body>

</html>