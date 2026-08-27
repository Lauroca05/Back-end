<?php

$peso = 80.0;
$altura = 1.70;

$imc = $peso / ($altura*$altura);

echo "Seu imc é: ", $imc;
echo "<br>";b    

if($imc < 19){
    echo "Abaixo do Peso Ideal";
} elseif ($imc >= 19 && $imc <= 24) {
    echo "Peso Ideal";
} elseif ($imc >= 25 && $imc <= 29) {
    echo "Sobrepeso";
} elseif ($imc >= 30 && $imc <= 34) {
    echo "Obesidade Grau I";
} elseif ($imc >= 35 && $imc <= 39) {
    echo "Obesidade Grau II";
} else {
    echo "Obesidade Grau III";
}

?>



