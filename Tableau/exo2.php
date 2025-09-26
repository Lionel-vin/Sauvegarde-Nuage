<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue de Produits</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            line-height: 1.6;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #555;
        }
        h2 {
            color: #333;
        }
        p {
            margin: 5px 0;
        }
        hr {
            border: 1px solid #ddd;
            margin: 20px 0;
        }
    </style>
</head>
<body>

<h1>🛒 Catalogue de Produits</h1>

<?php
//  Création du tableau associatif des produits
$produits = [
    [
        'nom' => 'Smartphone X200',
        'prix' => 299.99,
        'description' => 'Un smartphone performant avec 128 Go de stockage, écran AMOLED et batterie longue durée.'
    ],
    [
        'nom' => 'Casque Bluetooth Pro',
        'prix' => 89.99,
        'description' => 'Casque sans fil avec réduction de bruit active et 20 heures d\'autonomie.'
    ],
    [
        'nom' => 'Montre Connectée FitTrack',
        'prix' => 59.99,
        'description' => 'Montre connectée pour le suivi de la santé, du sommeil et des activités sportives.'
    ],
    [
        'nom' => 'Odrinateur Portable UltraBook',
        'prix' => 899.99,
        'description' => 'Un ordinateur léger et rapide avec 16Go de RAM et 512 Go SSD'
        
    ],
    [
        'nom' => 'Manette ps4',
        'prix' => 49.99,
        'description' => 'Manette sans fil chargeable avec batterie qui '
    
    ]
    // à compléter avec 2 produits 
];
foreach($produits as $tableau){
    ?><h2><?php echo "".$tableau['nom']; ?></h2>
    <p><?php echo"Prix:".$tableau['prix'] ?></p>
    <p><?php echo"Description:".$tableau['description'] ?></p>
    <hr>
    <?php

}
// Boucle foreach pour afficher chaque produit

// à compléter 


?>

</body>
</html>