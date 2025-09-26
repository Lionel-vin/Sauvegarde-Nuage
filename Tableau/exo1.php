<?php
$note=[
    'Alice'=>15,
    'Bob'=>12,
    'Diana'=>18,
    'Charly'=>9,
    'Ethan'=>13
];
foreach ($note as $elev => $not){
    echo "$elev a $not/20";
    echo'<br>';
}
$total=0;
foreach ($note as $not){
    $total+=$not;
}
$moyenne=$total/count($note);
echo '<br>';
echo "la moyenne est $moyenne";
?>