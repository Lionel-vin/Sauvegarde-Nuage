<?php
$nombre=$_GET['nombre'];
$nombre=$nombre*rand(1,5)/2;
echo "$nombre";
echo"<br>";
$nombre++;
$nombre=round($nombre);
echo "$nombre";

?>