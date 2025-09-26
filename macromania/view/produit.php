<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/produit.css">
    <link rel="stylesheet" href="../css/accueil.css">
    <script src="../js/unproduit.js"></script>
    <title>Document</title>
</head>
<body>
    <div onclick="afficheUnproduit(this);" class="background" style="margin-left:<?php echo $espace;?>px; margin-top:<?php echo $taille;?>px;" >
        <div class="supprim">

        </div>
        <div class="photo" style="background-image: url('<?php echo /*$_POST['photo']*/$photo; ?>');">
        <p class="imageinfo"><?php echo $photo;?></p>
        <p class="idpro"><?php echo $id ?></p>
        </div>
        <div class="desc">
            <br><strong> 
                <p class="titr"><?php echo $nom;?>(<?php echo $prix;?>€)
            </strong></p> 
            <p class="d">
            
            <BR><?php echo $description; ?> <br> 

            Quantité=<?php echo $qte; ?> <br>

            date de fin=<?php echo $date; ?>
            </p>
        </div>
                <?php /*$qt=$_POST['qte'];*/
                    if($qte<10){?>
        <div class="rupt">
                      <p class="r">En rupture</p>
                      </div>
        <?php 
                }?>   
    </div>
</body>
</html>