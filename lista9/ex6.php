<?php
$playlist = [ "12 to 12 (sombr)", "Odres novos (Gerador pela imaculada)", "Lady gaga(peso pluma)", 
"Mercedita(Grupo querência)", "Uma criança com seu olhar(CBJR)", "Earrings(Malcolm Todd)"];
$totalMusicas = count($playlist);

echo "Músicas na playlist:\n";
foreach ($playlist as $musica) {
    echo "- ". $musica . "\n";
}

echo "\nTotal de músicas na playlist: " . $totalMusicas;
?>