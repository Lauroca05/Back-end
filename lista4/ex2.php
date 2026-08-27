<?php

$cortesia= "sim";
$ingresso = "nao";

echo "Bem vindo ao camarote da Fapi <br>";

if($ingresso == "sim" || $cortesia == "sim"){
    echo "Pode entrar e curtir a night";
}
else{
    echo "Sem ingresso ou cortesia
    ";
}
