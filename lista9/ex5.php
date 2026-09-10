<?php
$celulares = ["(14) 12345-6789", "(14) 97654-0505", "(14) 5553-2109", "(14) 09876-5432", "(14) 94321-0987"];
$totalContas = 0;

echo "Lista de celulares:\n";

foreach ($celulares as $celular) {
    echo $celular . "\n";
    $totalContas++;
}

echo "\nTotal de contas/números: " . $totalContas;
