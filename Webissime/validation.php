<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background-color: #f5e02c;">
    <h1>Votre Inscription est bien effective</h1> <br>
    <h2>Vous trouverez ci-dessous les informations saisies pour votre inscription:</h2><br>
<?php
if(is_null($_POST['image']))
$_POST['image']="aucun fichier joint";
foreach($_POST as $pal => $valeur){
    echo "-".$pal."= ".$valeur.'<br>';
}

?>
</body>
</html>


