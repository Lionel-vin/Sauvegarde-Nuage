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
?>