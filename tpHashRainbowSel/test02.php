<?php
$monMotDePasse="huilo12%¨0";
//echo "la taille de cette empreinte haché en md5 est ".strlen($empreinte)."bit";
for($i=0;$i<10;$i++){
    $empreinte=hash("sha256",$monMotDePasse,false); 
    echo "si mon mot de passe est $monMotDePasse alors l'empreinte est $empreinte \n";
}
    
?>