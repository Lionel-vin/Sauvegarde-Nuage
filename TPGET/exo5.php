<?php
$lettre=$_GET['lettre'];
if($lettre!="z"){
$asc=ord($lettre)+1;
$lettre=chr($asc);
echo "$lettre";
}
else
echo "allez";
?>
