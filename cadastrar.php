<?php

include "config/conexao.php";

$nome = $_POST["nome"];
$categoria = $_POST["categoria"];
$preco = $_POST["preco"];
$qtd = $_POST["quantidade"];

$nomeimagem = null;
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $extensoesPermitidas = ["jpg", "jpeg", "png", "webp"];
    $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas, true)) {
        echo "Formato de imagem não permitido. Apenas JPG, JPEG, PNG e WEBP são aceitos.";
        exit;
    }

    if ($_FILES['imagem']['size'] > 2 * 1024 * 1024) {
        echo "Imagem muito grande. O tamanho máximo permitido é 2MB.";
        exit;
    }

    $nomeimagem = uniqid() . "." . $extensao;
    move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $nomeimagem);
}


$sql = "INSERT INTO tb_produtos(nome, qtd, categoria, preco, imagem)
        VALUES ('$nome', '$qtd','$categoria', '$preco', '$nomeimagem')";


if ($conexao->query($sql)){
    echo "Produto cadastrado com sucesso!";
}else{
    echo "Erro ao cadastrar o produto!";
}
echo "<br><a href='cadastrar.html'>Voltar</a>";