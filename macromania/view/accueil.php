<?php
include_once '../fonctionphp/ajouterproduit.php';
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    ajout($_POST['nom_p'],$_POST['descript'],$_POST['pri'],$_POST['fournisseur'],$_POST['categ'],$_POST['dat'],$_POST['qte'],$_FILES['phot']['name'],$_FILES['phot']['tmp_name']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/accueil.css">
    <link rel="stylesheet" href="../brouillon.css">
    <title>Macromania</title>
    <script src="../js/unproduit.js"></script>
</head>
<body>
    <div class="head">
        <h1>MACROMANIA</h1>
    </div>
    
    <!--############################ formulaire ###############################################################-->
    <div id="fond">

        <div id="formulaire">
            <a href="#" class="close">&times;</a>
            <form action="#" method="POST" enctype="multipart/form-data">
                    <label for="">Nom du produit: <input required type="text" name="nom_p"></label> <br> <br> <br>
                    <label for="">Description du produit: <input required type="text" name="descript"></label> <br><br><br>
                    <label for="">Prix: <input required type="text" name="pri"></label><br><br><br>
                    <label for="">Fournisseur: 
                    <select name="fournisseur" id="">
                        <option value="1">Sony</option>
                        <option value="2">Microsoft</option>
                        <option value="3">Nvdia</option>
                    </select>
                </label><br><br><br>
                <label for="">Catégorie: <select name="categ" id="">
                    <option value="1">Accessoires</option>
                    <option value="2">Consoles</option>
                    <option value="3">Goodies</option>
                    <option value="4">Jeux vidéo</option>
                </select></label><br><br><br>
                <label for="">Date de fin: <input required type="datetime" name="dat" id=""></label><br><br><br>
                <label for="">Quantité: <input required type="number" name="qte" id=""></label><br><br><br>
                <label for="">Choisir la photo: <input required type="file" name="phot" id=""></label><br><br><br><br>
                <input required type="submit" value="Ajouter" class="sub">
            </form>
        </div>
    </div>
    <!--#############################################################################################################-->
    
    
    <!--########################################## UN PRODUIT ###################################################################-->
    <div class="ici"></div>
    <!--#############################################################################################################-->

    <div class="enbas">
        <div class="menu">
            <ul class="liste-menu">
                <li><a href="accueil.php?$cat=1" class="lien">Jeu video</a></li>
                <li><a href="accueil.php?$cat=2" class="lien">Accessoires</a></li>
                <li><a href="accueil.php?$cat=3" class="lien">Consoles</a></li>
                <li><a href="accueil.php?$cat=4" class="lien">Goodies</a></li>
            </ul>
        </div>
        <div class="produit">
            <?php
            $c=1;
            if(isset($_GET['$cat']))
            $c=$_GET['$cat'];
            else
            $c=1;
            include_once '../fonctionphp/affichageproduit.php';
            
            affichage_produit($c);
            ?>
        </div>
        <a href="#fond" class="ajouter">Ajouter un produit</a>
    </div>
   
</body>
</html>