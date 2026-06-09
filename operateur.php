<?php
do {

do {
    $n=readline("veuillez saisir un numero: ");
    
    
} while($n<100000000 || $n>999999999);

$operateur = (int)($n / 10000000);
if ($operateur == 77 || $operateur == 78 || $operateur == 71) {
    echo "######################  Orange SN !  ###################### \n";
}

elseif ($operateur == 76) {
    echo "###################### Yas SN ! ######################\n";

}

elseif ( $operateur == 70 ){
    echo "###################### Expresso SN ! ###################### \n";
}
elseif ( $operateur == 75 ){
    echo " ######################  Promobile SN! ###################### \n";
}

}  while($n>100000000 || $n<999999999);
?>