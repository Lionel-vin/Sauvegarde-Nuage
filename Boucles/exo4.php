<?php
$rep="oui";
while($rep=="oui"){
    echo"=== Distributeur de billet ===\n";
    echo"Entrer le montant que vous souhaitiez retirer (multiple de 10):";
    $montant=fgets(STDIN);
    while($montant%10!=0){
        echo"Entrer le montant que vous souhaitiez retirer (multiple de 10):";
        $montant=fgets(STDIN);
    }
    echo "Répartition des billets:\n";
    $cpt=0;
    if($montant>=50){
        $cpt=floor($montant/50);
        $montant=$montant%50;
        echo "-50€: $cpt\n";
    }
    if($montant>=20){
        $cpt=floor($montant/20); 
        $montant=$montant%20;
        echo "-20€: $cpt\n";
    }
    if($montant>=10){
        $cpt=floor($montant/10);
        $montant=$montant%10;
        echo "-10€: $cpt\n";
    }
    echo "Voulez-vous effectuer un autre retrait? (oui/non):";
    $rep=trim(fgets(STDIN));
}
echo "Merci d'avoir utilisé notre disributeur";
?>