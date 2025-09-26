<?php 
$majoration1=0.05;
$majoration2=0.075;
$majoration3=0.10;
$amende=175;
$retard=1;

 switch($retard){
     case 1:
         $amende+=$amende*$majoration1;
         break;
     case 2:
         $amende+=$amende*$majoration2;
         break;
     case 3:
         $amende+=$amende*$majoration3;
         break;
     }
     echo "vous devez payer une amende de $amende\nPayer votre amende";

?>