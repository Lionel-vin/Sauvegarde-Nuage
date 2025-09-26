<?php
include_once 'getdonne.php';
include_once 'connexion.php';
function affichage_produit($n){
    $bdd=connection();
    $donx=getdonne($n, $bdd);
    $espace=0;
    $taille=0;
    //echo count($donx);
     for($i=0;$i<count($donx);$i++){
        $id=$donx[$i]['idproduit'];
        $photo=$donx[$i]['Photo'];
        $nom=$donx[$i]['nom'];
        $description=$donx[$i]['description'];
        $prix=$donx[$i]['prix'];
        $qte=$donx[$i]['qte'];
        $date=$donx[$i]['date_fin'];
        //disposition des produits
        //if($i%4==0)
        if($i%4!=0)
        $espace=$espace+270;
        include '../view/produit.php';
        if(($i+1)%4==0){
         echo '<br>';
         $espace=0;
         $taille=$taille+400;
        }
       
        
     }
 }
?>