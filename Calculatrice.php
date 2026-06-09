<?php
do{
     echo"1-Addition\n";
     echo"2-Soustraction\n";
     echo"3-Multiplication\n";
     echo"4-Divi9sion\n";
     echo"5-Quitter\n";
     $choix=readline ("Entrez votre choix :");
     switch ($choix) {
        case 1:
            $a = readline("veuillez saiair un nombre: ");
            $b = readline("veuillez saiair un nombre: ");
            $somme= $a + $b ;
            echo $a." + ".$b." = ".$somme."\n" ;
            break;
        case 2:
            $a = readline("veuillez saiair un nombre: ");
            $b = readline("veuillez saiair un nombre: ");
            $soustraction= $a - $b ;
            echo $a." - ".$b." = ".$soustraction."\n";
            break;
        case 3:
            $a = readline("veuillez saisir un nombre: ");
            $b = readline("veuillez saiair un nombre: ");
            $multiplication= $a * $b ;
            echo $a." x ".$b." = ".$multiplication."\n" ;
            break;
        case 4:
            $a = readline("veuillez saiair un nombre: ");
            do{
             $b = readline("veuillez saiair un nombre: ");

            } while ($b==0);
            $division = $a / $b ;
            echo $a." / ".$b." = ".$division."\n" ;
            break;
        default: echo "Choix indisponible\n";

     }
} while ($choix !=5);
echo "Au revoir!\n"
?>
