<?php
$lance=0;
$de=0;
while($de!=6){
    $de=rand(1,6);
    echo "Lancé de dé: $de";
    $lance++;
}
echo "Vous avez trouvé 6 au bout de $lance lancée";
?>