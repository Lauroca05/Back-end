<?php

$opacao = 2;
echo '<h1 style="color: green;">Bem vindos a JUMANJI </h1> <br>';
echo "1 Ver personagens<br>";
echo "2 Ver ranking<br>";
echo "3 Configurações <br>";
echo "4 Sair <br> <br>";

switch ($opacao) {
    case 1:
        echo "Você escolheu: Ver personagens";
            echo "Dr. Xander (Bravestone)";
            echo "Ruby Roundhouse (Ruby)";
            echo "Professor Shelly Oberon (Shelly)";
        break;
    case 2:
        echo "Você escolheu: Ver ranking  <br>";
        echo "1.Dr. Xanderzinho05  <br>";
        echo "2.Jaguar67 <br>";
        echo "3.01DanceKiller <br>";
        break;
    case 3:
        echo "Você escolheu: Configurações";
        break;
    case 4:
        echo "Você escolheu: Sair";
        break;
    default:
        echo "Opção inválida";
}