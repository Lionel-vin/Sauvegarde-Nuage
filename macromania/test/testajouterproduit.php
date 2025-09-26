<?php
    include_once '../fonctionphp/ajouterproduit.php';
    if(ajout($_POST['nom_p'],$_POST['descript'],$_POST['pri'],$_POST['fournisseur'],$_POST['categ'],$_POST['dat'],$_POST['qte'],$_FILES['phot']['name'],$_FILES['phot']['tmp_name']))
        echo 'fonctionne';

    else
        echo 'erreur';
?>