<?php
include "config/conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$senha = password_hash($senha, PASSWORD_DEFAULT);

$sql = "SELECT * FROM tb_usuarios WHERE email = :email";
$consulta = $conexao->prepare($sql);
$consulta->execute(["email" => $email]);

if ($consulta->rowCount() > 0) {
    echo "E-mail já cadastrado.";
} else {
    $sql = "INSERT INTO tb_usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
    $consulta = $conexao->prepare($sql);
    $consulta->execute([
        "nome" => $nome,
        "email" => $email,
        "senha" => $senha
    ]);
    echo "Usuário cadastrado com sucesso!";
}