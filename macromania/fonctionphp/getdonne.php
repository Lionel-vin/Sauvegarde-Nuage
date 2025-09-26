<?php
include_once 'connexion.php';
function getdonne($l){//fonction qui retourne un tableau associatif des données dans la base de données
    $bdd=connection();
    switch($l){
        case 1://on prend les jeux video
            $r=$bdd->prepare('Select * from produit where categorie=4');
            $r->execute();
            $d=$r->fetchAll();
            break;
        case 2://Accessoires
            $r=$bdd->prepare('Select * from produit where categorie=1');
            $r->execute();
            $d=$r->fetchAll();
            break;
        case 3://Consoles
            $r=$bdd->prepare('Select * from produit where categorie=2');
            $r->execute();
            $d=$r->fetchAll();
            break;
        case 4://Goodies
            $r=$bdd->prepare('Select * from produit where categorie=3');
            $r->execute();
            $d=$r->fetchAll();
            break;
        default:
            $d="erreur";
    }
    return $d;
}
?>