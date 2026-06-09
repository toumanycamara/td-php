<?php 
$n = readline(" Veuillez saisir : ");

if ($n > 0) {
    echo " Positif ";
} // L'accolade doit être fermée ici
elseif ($n < 0) {
    echo " négatif ";
} 
else {
    echo " nul ";
}
?>