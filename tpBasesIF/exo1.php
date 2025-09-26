<?php 
$age=20;
$sexe="F";
switch($sexe){
    case "H":
        if($age<18)
            echo "vous êtes mineur vous êtes un homme";
        else
            echo "vous êtes majeur vous êtes un homme";
        break;
    case "F":
        if($age<18)
            echo "vous êtes mineure vous êtes une femme";
        else
            echo "vous êtes majeure et vous êtes une femme";
        break;
    default:
        if($age<18)
            echo "vous êtes mineur(e)";
        else
            echo "vous êtes majeur(e)";
        break;
}
?>