<?php
do {
$n=readline("veuillez saisir une valeur: ");
echo" 1: positif / negatif / nul\n ";
echo" 2: pair / impair \n";
echo" 3: premier \n";
echo" 4: Parfait \n";
echo" 5: Quitter \n";
$choix=readline ("Entrez votre choix :");
switch ($choix) {
case 1:
    if ($n>0){ 
        echo " &n est Positif!\n";
    }
    elseif ($n<0) {
        echo " $n est negatif!\n";

        
    }
    else {
        echo " $n est nul!\n";
    }

            break;
case 2:
    if ($n%2==0){
        echo "$n est pair\n";

    }
    else{
    echo " $n est impair\n";
    }
    break;
case 3:
    $cpt=0;
    for ($i=1; $i<=$n;$i++){
        if ($n % $i==0){
            $cpt++;

        }
        if ($cpt==2){
        echo"$n est premier\n";
}
    
else{
    echo "$n n'est pas premier \n";
}
    }
        break;

case 4:
        $somme=0;
    for ($i=1;$i<$n;$i++){
        $somme = $somme +$i;
    }
    if ($somme=$n){
        echo " $n est Parfait\n";

    }
    else {
        echo "$n n'est pas parfait\n ";
    }
    break;
    default : echo "Choix indisponible\n";

} 
} while($choix!=5);
echo "Au revoir \n";
?>