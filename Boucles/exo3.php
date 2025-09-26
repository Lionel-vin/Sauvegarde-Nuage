<?php
$a=0;
echo "$a\t";
$b=1;
echo "$b\t";
for($i=0;$i<8;$i++){
    $tmp=$b;
    $b=$b+$a;
    echo"$b\t";
    $a=$tmp;
}
?>