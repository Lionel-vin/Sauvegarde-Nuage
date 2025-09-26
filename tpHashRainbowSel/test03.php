<?php
$monMotDePasse="huilo12%¨0";
//echo "la taille de cette empreinte haché en md5 est ".strlen($empreinte)."bit";
for($i=0;$i<10;$i++){
    $empreinte= password_hash($monMotDePasse, PASSWORD_DEFAULT);
    
    echo "si mon mot de passe est $monMotDePasse alors l'empreinte est $empreinte \n";
}
    
?>