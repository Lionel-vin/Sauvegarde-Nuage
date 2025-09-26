<?php
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$civilite=$_POST['civilite'];
$sit=$_POST['situation'];
$dispos=$_POST['interets'];
echo "$civilite $nom $prenom <br> Nous avons bien reçu que votre situation actuelle est $sit et que vous êtes disponible:<br>";
foreach($dispos as $unedispo)
    echo "-$unedispo <br>";
?>