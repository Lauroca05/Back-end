<?php

$opacao = 2;
echo "Bem vindos a ALARES INTERNET <br>";   
echo "1 Suporte Técnico <br>";
echo "2 Segunda via da fatura <br>";
echo "3 Falar com atendente <br>";
echo "4 Sair <br> <br>";

switch ($opacao) {
    case 1:
        echo "Você escolheu: Suporte Técnico";
        break;
    case 2:
        echo "Você escolheu: Segunda via da fatura";
        break;
    case 3:
        echo "Você escolheu: Falar com atendente";
        break;
    case 4:
        echo "Você escolheu: Sair";
        break;
    default:
        echo "Opção inválida";
}