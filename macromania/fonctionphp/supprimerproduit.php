<?php
include_once 'connexion.php';
function supprimer($idp){
    $bdd=connection();
    $req=$bdd->prepare('Delete from produit where idproduit='.$idp);
    $req->execute();
}
?>