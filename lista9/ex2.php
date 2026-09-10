<?php

$seguidores= ["João", "Maria", "José", "Ana", "Pedro"];
$soma = 0;

foreach ($seguidores as $pessoas) {
        echo "$pessoas <br>";
        $soma = $soma + 1;
}

echo "A primeira pessoa da lista é: $seguidores[0] <br>";   