<?php
include "config/conexao.php";

$id = $_POST["id"];
$nome = $_POST["nome"];
$raça = $_POST["raça"];
$precoserviço  = $_POST["preco do serviço"];

$sql = "UPDATE tb_produtos SET
        nome = '$nome',
        raça = '$raça',
        precoserviço = '$precoserviço',
        raça= '$raça'
        WHERE id = $id";

if ($conexao->query($sql)) {
    echo "Pet cadastrado com sucesso👌";
} else {
    echo "Erro ao cadastrar pet ❌";
}

echo "<br><a href='listar.php'>Voltar para a lista</a>";
?>