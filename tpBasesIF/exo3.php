<?php 
$heure=34;
if($heure>=6 && $heure<=11)
    echo"bonne matinée";
    elseif(($heure<=5 && $heure>=0) && $heure<=23)
    echo "Bonne nuit";
    elseif($heure<=18)
    echo "Bon après-midi";
    elseif($heure<=21)
    echo "Bonne soirée";
    else
    echo "WHAT DU HEEEEEEEELLLLLL!!!!!!";
?>