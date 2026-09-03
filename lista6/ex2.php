<?php
$operacao = 2;
$saldo = 500;

switch ($operacao) {
    case 1:
        echo "Seu saldo é: ", $saldo;
        break;
    case 2:
        echo "voce escolheu:sacar dinheiro";
        break;
    case 3:
        echo "voce escolheu:depositar dinheiro";
        break;
    case 4:
        echo "voce escolheu:consultar extrato";
        break;
    default:
        echo "opcao invalida";
}