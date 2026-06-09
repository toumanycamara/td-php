<?php
$T=[];
$n = readline ("veuillez saisir la taille du tableau \n");
for ($i=0;$i<$n;$i++){
    $T[$i]=readline ("veuillez saisir un nombre \n");
}

for ($i=0;$i<$n;$i++){
    echo $T[$i]." ";
    
}
echo "\n";
for ($i=0;$i<intdiv($n,2);$i++){
    $temp = $T[$i];
    $T[$i] = $T[$n - 1 - $i];
    $T[$n - 1 - $i] = $temp;
    
    
}
for ($i=0;$i<$n;$i++){
    echo $T[$i] ."  ";
}
echo "\n";
?>