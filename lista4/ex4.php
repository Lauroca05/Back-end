<?php

$email= "laura.s@123";
$senha = "123";
$status= "desativado";

echo "Bem vindo ao Pinterest <br>";

if($email == "laura.s@123" && $senha == "123" && $status == "ativa"){
    echo "Acesso liberado <br>";
    header("Location: https://br.pinterest.com/");
}
else{
    echo "email ou senha invalido";
}