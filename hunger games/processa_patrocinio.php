<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido pelo Ministério da Informação.']);
    exit;
}

$arquivoJson = __DIR__ . '/patrocinios.json';

// Sanitização e validação dos dados enviados
$cidadao = trim(strip_tags($_POST['cidadao'] ?? ''));
$tributo = trim(strip_tags($_POST['tributo'] ?? ''));
$item    = trim(strip_tags($_POST['item'] ?? ''));
$mensagem = trim(strip_tags($_POST['mensagem'] ?? ''));

if ($cidadao === '' || $tributo === '' || $item === '') {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Preencha todos os campos obrigatórios de identificação da Capital.']);
    exit;
}

if ($mensagem === '') {
    $mensagem = 'Que a sorte esteja sempre a seu favor.';
}

// Lê os registros atuais ou cria array vazio caso o arquivo não exista
$listaAtual = [];
if (file_exists($arquivoJson)) {
    $conteudo = file_get_contents($arquivoJson);
    $decodificado = json_decode($conteudo, true);
    if (is_array($decodificado)) {
        $listaAtual = $decodificado;
    }
}

$novoRegistro = [
    'id'       => 'PAT-' . str_pad((string)(count($listaAtual) + 1), 3, '0', STR_PAD_LEFT),
    'cidadão'  => mb_substr($cidadao, 0, 60),
    'tributo'  => mb_substr($tributo, 0, 80),
    'item'     => mb_substr($item, 0, 80),
    'mensagem' => mb_substr($mensagem, 0, 180),
    'data'     => 'Transmissão Ao Vivo — ' . date('d/m/Y H:i')
];

// Adiciona no topo do feed
array_unshift($listaAtual, $novoRegistro);

// Mantém apenas os 25 patrocínios mais recentes para desempenho
$listaAtual = array_slice($listaAtual, 0, 25);

$salvo = file_put_contents(
    $arquivoJson,
    json_encode($listaAtual, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

if ($salvo === false) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Falha de permissão ao gravar no arquivo patrocinios.json.']);
    exit;
}

echo json_encode([
    'sucesso'  => true,
    'registro' => $novoRegistro
], JSON_UNESCAPED_UNICODE);