<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido.']);
    exit;
}

$tributoId = trim($_POST['tributo_id'] ?? '');
if ($tributoId === '' || !isset($_FILES['foto'])) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Selecione um tributo e um arquivo de imagem.']);
    exit;
}

$arquivo = $_FILES['foto'];
if ($arquivo['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Falha no envio do arquivo.']);
    exit;
}

// Valida tipo real da imagem
$tiposPermitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $arquivo['tmp_name']);
finfo_close($finfo);

if (!isset($tiposPermitidos[$mime])) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Formato inválido. Use apenas JPG, PNG ou WEBP.']);
    exit;
}

$pastaImagens = __DIR__ . '/imagens';
if (!is_dir($pastaImagens)) {
    mkdir($pastaImagens, 0755, true);
}

$extensao = $tiposPermitidos[$mime];
$nomeLimpo = preg_replace('/[^a-z0-9\-]/', '', strtolower($tributoId));
$nomeArquivo = $nomeLimpo . '-' . time() . '.' . $extensao;
$caminhoRelativo = 'imagens/' . $nomeArquivo;
$caminhoCompleto = $pastaImagens . '/' . $nomeArquivo;

if (!move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Não foi possível salvar a imagem na pasta imagens/.']);
    exit;
}

// Atualiza o vitoriosos.json com o caminho da nova foto
$jsonPath = __DIR__ . '/vitoriosos.json';
$vitoriosos = json_decode(file_get_contents($jsonPath), true) ?? [];
$encontrado = false;

foreach ($vitoriosos as &$v) {
    if ($v['id'] === $tributoId) {
        $v['foto'] = $caminhoRelativo;
        $encontrado = true;
        break;
    }
}
unset($v);

if (!$encontrado) {
    http_response_code(404);
    echo json_encode(['sucesso' => false, 'erro' => 'Tributo não encontrado no catálogo.']);
    exit;
}

file_put_contents($jsonPath, json_encode($vitoriosos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

echo json_encode([
    'sucesso' => true,
    'tributo_id' => $tributoId,
    'caminho' => $caminhoRelativo
], JSON_UNESCAPED_UNICODE);