<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<?php

function connection(){//conection à la base de donnée
    try{
        $bdd=new pdo('mysql:host=localhost;dbname=micromania;charset=utf8','user','user');
    }
    catch(PDOException $e){
        $bdd= "connexion echoué".$e->getMessage();
    }
    return $bdd;
}
function getdonne($l, $bdd){//fonction qui retourne un tableau associatif des données dans la base de données
    switch($l){
        case 0://on prend les jeux video
            $r=$bdd->prepare('Select * from produit where categorie=4');
            $r->execute();
            $d=$r->fetchAll();
            break;
        case 1://Accessoires
            $r=$bdd->prepare('Select * from produit where categorie=1');
            $r->execute();
            $d=$r->fetchAll();
            break;
        case 2://Consoles
            $r=$bdd->prepare('Select * from produit where categorie=2');
            $r->execute();
            $d=$r->fetchAll();
            break;
        case 3://Goodies
            $r=$bdd->prepare('Select * from produit where categorie=3');
            $r->execute();
            $d=$r->fetchAll();
            break;
        default:
            $d="erreur";
    }
    return $d;
}

function affichage_produit($n, $bdd){
   $donx=getdonne($n, $bdd);
   $espace=0;
   $taille=0;
   ?> <?php 
    for($i=0;$i<count($donx);$i++){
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
       include 'produit.php';
       if(($i+1)%4==0){
        echo '<br>';
        $espace=0;
        $taille=$taille+400;
       }
      
       
    }
}
function ajouter(){
    $bdd=connection();
    $nom=$_POST['nom_p'];
    $des=$_POST['descript'];
    $dates=$_POST['dat'];
    $prix=$_POST['pri'];
    $fournisseur=$_POST['fournisseur'];
    $categ=$_POST['categ'];
    $destination="";
    switch($categ){
        case 0:
            $destination="accessoires/";
            break;
        case 1:
            $destination="consoles/";
            break;
        case 2:
            $destination="goodies/";
            break;
        case 3:
            $destination="jeux/";
            break;
        default:
            echo "error";
    }
    if(isset($_FILES['phot'])){

        move_uploaded_file($_FILES['phot']['tmp_name'], $destination.$_FILES['phot']['name']);
        $img=$_FILES['phot']['name'];
    }
    else
        $img="oulala";
    $act=$bdd->prepare("insert into produit(nom, description,prix,date_fin,fournisseur,categorie,Photo) values(:n,:d,:p,:df,:f,:c,:ph");
    $st=$act->bindValue(':n',$nom,PDO::PARAM_STR);
    $st=$act->bindValue(':d',$des,PDO::PARAM_STR);
    $st=$act->bindValue(':p',$prix,PDO::PARAM_INT);
    $st=$act->bindValue(':df',$dates,PDO::PARAM_STR);
    $st=$act->bindValue(':f',$fournisseur,PDO::PARAM_STR);
    $st=$act->bindValue(':ph',$img,PDO::PARAM_STR);
    $act->execute();
}
?>
</body>
</html>