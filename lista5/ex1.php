<?php

$nome_aluno = "Joãozinho";
$nota_final = "7";

echo "Bem vindo ao Controlador de notas <br>";

if ($nota_final >= 6) {
    echo "Aluno Aprovado! <br>";
} else {
    echo "Aluno Reprovadoo";
}