<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des voitures</title>
</head>

<body>
    <h1>Gestion des voitures</h1>

    <!-- Formulaire de saisie d'une nouvelle voiture -->
    <h2>Ajouter une nouvelle voiture</h2>
    <form action="ajouter_voiture.php" method="post" enctype="multipart/form-data">
        <label for="marque">Marque :</label>
        <input type="text" name="marque" id="marque" required><br><br>
        <label for="modele">Modèle :</label>
        <input type="text" name="modele" id="modele" required><br><br>
        <label for="annee">Année :</label>
        <input type="number" name="annee" id="annee" required><br><br>
        <label for="fichier">Fichier :</label>
        <input type="file" name="fichier" id="fichier" required><br><br>
        <input type="submit" value="Ajouter voiture">
    </form>

    <!-- Liste des voitures déjà insérées -->
    <h2>Voitures insérées</h2>
    <?php
    // Connexion à la base de données (à remplacer par vos paramètres de connexion)
    try{
        $bdd=new pdo('mysql:host=localhost;dbname=voiture;charset=utf8','utilisateur','utilisateur');
    }
    catch(PDOException $e){
        echo "connexion echoué".$e->getMessage();
    }

    // Récupération des voitures depuis la base de données
    $acte=$bdd -> prepare('select marque, modele,annee,photo from voitures;');
    $acte->execute();
    $donnee=$acte->fetchAll();
    ?>
    <ul>
    <?php
    foreach($donnee as $don){
        ?><li><?php  
        echo $don['marque'].",".$don['modele']."(".$don['annee'].")<br>"."<img src='".$don['photo']."'>";
        
        ?></li><?php
    }
    ?>
    <!--affichage des voitures-->

    </ul>

    
</body>

</html>