<?php
$majoration1=0.05;
$majoration2=0.075;
$majoration3=0.10;
$amende=175;
$retard=1;
if($retard==1)
    $amende+=$amende*$majoration1;

elseif($retard==2)
    $amende+=$amende*$majoration2;
elseif($retard==3)
    $amende+=$amende*$majoration3;
echo "vous devez payer une amende de $amende<br>Payer votre amende";




?>