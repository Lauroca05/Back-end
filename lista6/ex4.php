<?php

$opacao = 3;
echo '<h1 style="color: green;">Bem vindos a JUMANJI </h1> <br>';
echo "1 Ver personagens<br>";
echo "2 Ver ranking<br>";
echo "3 Configurações <br>";
echo "4 Sair <br> <br>";

switch ($opacao) {
    case 1:
        echo "Você escolheu: Ver personagens";
        
        break;
    case 2:
        echo "Você escolheu: Ver ranking";
        break;
    case 3:
        echo "Você escolheu: Ver minha lista";
        break;
    case 4:
        echo "Você escolheu: Sair";
        break;
    default:
        echo "Opção inválida";
}