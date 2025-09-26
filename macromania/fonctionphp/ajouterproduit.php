<?php
    include_once 'connexion.php';
    function ajout($nom,$description,$prix,$fournisseur,$categorie,$dates,$qte, $photoname/*Nom de la photo*/,$photopath/*photo tmp*/){
        $bdd=connection();
        $destination="";
        switch($categorie){
            case 1:
                $destination="../accessoires/";
                break;
            case 2:
                $destination="../consoles/";
                break;
            case 3:
                $destination="../goodies/";
                break;
            case 4:
                $destination="../jeux/";
                break;
            default:
                echo "error";
        }
    move_uploaded_file($photopath,$destination.$photoname);
    $ph=$destination.$photoname;
    $act=$bdd->prepare("insert into produit(nom, description,prix,qte,date_fin,fournisseur,categorie,Photo) values(:n,:d,:p,:q,:df,:f,:c,:ph)");
    $st=$act->bindValue(':n',$nom,PDO::PARAM_STR);
    $st=$act->bindValue(':d',$description,PDO::PARAM_STR);
    $st=$act->bindValue(':p',$prix,PDO::PARAM_INT);
    $st=$act->bindValue(':q',$qte,PDO::PARAM_INT);
    $st=$act->bindValue(':df',$dates,PDO::PARAM_STR);
    $st=$act->bindValue(':f',$fournisseur,PDO::PARAM_INT);
    $st=$act->bindValue(':c',$categorie,PDO::PARAM_INT);
    $st=$act->bindValue(':ph',$ph,PDO::PARAM_STR);
    $ex=$act->execute();
    return $ex;
    }
?>