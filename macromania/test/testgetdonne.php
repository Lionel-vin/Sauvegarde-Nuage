<?php
include_once '../fonctionphp/getdonne.php';
 //var_dump(getdonne(2));

 if (is_array(getdonne(2)))
    echo 'fonctionne';
else
    echo 'errreur';
?>