<?php

do {
    // Réinitialiser le tableau à chaque tentative
    $chiffres = [];

    echo "Veuillez saisir un numéro de 9 chiffres :\n";

    // Saisie chiffre par chiffre
    for ($i = 0; $i <= 8; $i++) {
        do {
            $c = (int)readline("Chiffre " . ($i + 1) . " : ");

            // Vérifier que c'est bien un chiffre (0-9)
            if ($c < 0 || $c > 9) {
                echo "  Entrez un chiffre entre 0 et 9 !\n";
            }
        } while ($c < 0 || $c > 9);

        $chiffres[] = $c;
    }

    // Extraire les 2 premiers chiffres
    $debut = $chiffres[0] * 10 + $chiffres[1];

    // Vérifier les 2 premiers chiffres
    $prefixes_valides = [77, 78, 71, 76, 70, 75];

    if (!in_array($debut, $prefixes_valides)) {
        echo "\n Saisissez un numéro commençant par 77, 78, 71, 76, 70 ou 75 !\n\n";
        $valide = false;
    } else {
        $valide = true;
    }

} while (!$valide);

// Reconstituer le numéro complet
$numero = implode("", $chiffres);
echo "\nNuméro saisi : " . $numero . "\n";

// Déterminer l'opérateur
if ($debut == 77 || $debut == 78 || $debut == 71) {
    echo "Opérateur : Orange SN\n";
} elseif ($debut == 76) {
    echo "Opérateur : Yas SN\n";
} elseif ($debut == 70) {
    echo "Opérateur : Expresso SN\n";
} elseif ($debut == 75) {
    echo "Opérateur : Promobile SN\n";
}
?>