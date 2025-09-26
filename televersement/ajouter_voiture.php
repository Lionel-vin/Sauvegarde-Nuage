<?php
// Vérification si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupération des données du formulaire
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $annee = $_POST['annee'];
    // Connexion à la base de données (à remplacer par vos paramètres de connexion)
    try{
        $bdds=new pdo('mysql:host=localhost;dbname=voiture;charset=utf8','utilisateur','utilisateur');
    }
    catch(PDOException $e){
        echo "connexion echoué".$e->getMessage();
    }
    
    
    
    
    
    $fichiers=['.png','.jpg','jpeg','.gif'];
    
    // Vérification si un fichier a été téléchargé
   /* if(isset($_FILES['fichier'])){
        echo "pas de photos envoyé";
    }*/
        
   $type=substr($_FILES['fichier']['name'], strlen($_FILES['fichier']['name'])-3);
   
    if(!$_FILES['fichier']['error']==0){
        echo "erreur de fichiers";
    }
    elseif($_FILES['fichier']['size']>=1000000){
        echo "depassement de taille";
    }
    elseif(!in_array(substr($_FILES['fichier']['name'], strlen($_FILES['fichier']['name'])-4),$fichiers)) {
        echo "fichier invalide, votre fichier est de type <strong>".$type."</strong>, les fichiers valides sont de type png,jpg,jpeg et gif";
    }
        
        
       
        
        // à compléter

        //Vérification de la taille du fichier qui ne doit pas dépassé 1Mo soit 1000000 octets
        // à compléter
        
        // Déplacer le fichier téléchargé vers le répertoire souhaité
        // à compléter
        
        // Ajouter la voiture à la base de données
        // à compléter
        
        // Redirection vers la page principale après l'ajout
        
        else{
            $destination="files/".$_FILES['fichier']['name'];
            var_dump($destination);
            echo "fichier valide, stocké dans ".$_FILES['fichier']['tmp_name']."sera deplacé dans ".$destination;
            move_uploaded_file($_FILES['fichier']['tmp_name'], $destination);
            
            //insertion des donnes dans bdd
            $action=$bdds->prepare('insert into voitures(marque,modele,annee,photo) values(:marque,:modele,:annee,:photo)');
            $bv=$action->bindValue(':marque',$marque,PDO::PARAM_STR);
            $bv=$action->bindValue(':modele',$modele,PDO::PARAM_STR);
            $bv=$action->bindValue(':annee',$annee,PDO::PARAM_INT);
            $bv=$action->bindValue(':photo',$destination,PDO::PARAM_STR);
            $action->execute();
            header('Location: indexbb.php');
        }
    exit;
}
