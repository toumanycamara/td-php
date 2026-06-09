<style>
   body{
    background: maroon;
    color: white;
    overflow-x: hidden;
    
    
  
   
   }
   p{
    font-size: 24px;
   }
   h1{
    color: aqua;
   }
strong{
    color: cyan;
}
.exo1{
    width: 80%;
    margin: 0 auto;
    background-color: black;
    text-align: justify;
    text-align: center;
    border-radius: 10px;
    height: auto;
}
</style>








<div class="exo1">
    <h1>Exo1:</h1>
<?php 

$jours = [
     "Lundi",
     "Mardi",
     "Mercredi",
     "Jeudi",
     "Vendredi",
     "Samedi",
     "Dimanche"

];


    


?>
<p>  <strong>Affichage du premier jour :</strong>  <?php echo " ". $jours ["0"];?></p>
<p> <strong>Affichage du dernier jour :</strong>  <?php echo " ".$jours ["6"]; ?></p>
<p> <strong>Affichage de tous les  jours : </strong><br> <?php foreach ($jours as $value){
    echo "$value <br>";
    
}
?></p>
</div>
















<div class="exo1">
    <h1>Exo 2:</h1>
<?php 

$fruits = [
 "Pomme ",
 "Banane",
 "Orange",
 "Mangue",

    

];

?>
<p> <strong>Le nommbre de fruits :</strong>
    <?php echo count($fruits);

    ?> </p>

    <p> <strong>le nombre de Fruits :</strong>
         <?php 
         $fruits[] ="Ananas";
         
         echo count($fruits);

    ?>
    

</strong>
    </p>

?>
</div>











<div class="exo1">
    <h1>Exo 3:</h1>
<?php 
$notes = [ 12,
         15,
         18,
         10,
         14];
$moy = array_sum($notes)/5;
?>
<p> <strong>Les notes de l'eleve:</strong> <br> <?php
foreach ($notes as  $value ){
    echo  "$value <br>";
}  ?></p>
<p> <strong> Moyenne :</strong>  <?php echo $moy; ?> </p>
</div>












<div class="exo1">
    <h1>Exo4:</h1>
<?php 
$couleurs = ["Rouge", "vert","Bleu","Jaune"]
?>
<p> <strong>Existence de Bleu ? <br></strong>
<?php  
if ($value = $couleurs[2]){
        echo $value . "  existe <br>";
         }
        else {
           echo $value . " n'existe pas <br>";
        }
         if ($value != $couleurs){
        echo  " La couleur Noir n'existe pas";
         }
        else {
           echo $value . " existe ";
        }
     
        ?> 
        </p>
           <br> 
</div>















 <div class="exo1">
    <p><h1>Exo 5:</h1>
        <?php 
        $etudiant=[
            "prenom"=> "Awa",
             "nom"=> "Diallo",
              "age"=> 20

        ]
        
        ?>
         Prenom : <?php 
        echo $etudiant["prenom"] ;?></p>
        <p>age : <?php 
        echo $etudiant["age"]." ans" ;?></p>

        <p>Informations de l'etudiant : <br>
        <?php foreach($etudiant as $key => $value){
            echo "<strong>$key </strong> : $value <br>";
        }
        ?>
</p>
 </div>      














        <div class="exo1">
            <h1>Exo6:</h1>
        <?php 
        $produit=[
            "nom" => "Ordinateur",
            "Prix" => 350000,
            "Stock" =>15
        ]

        
        
        ?>
        <p>Nom du produit : <?php echo $produit["nom"];?></p>
         <p> prix du produit : <?php echo $produit["Prix"];?></p>
         <?php 
         if ($produit["Stock"] > 0) {
            echo "Produit disponible !";
            
         }
         else {
                echo "Produit non disponible !";
            }
         
         ?>
         <br></div>












        <div class="exo1">
            <h1>Exo 7:</h1>
         <?php 
         $contacts = [ 
            "Ali" => 770000001,
            "Fatou" => 770000002,
            "Moussa" => 770000003,

         ]
         
         
        ?>
        <p>Numero de Fatou: <?php echo  $contacts["Fatou"] ?></p>
        <?php  $contacts["Bintou"] = 770000004 ?>
        <h2>Mes contacts <br></h2>
        <p>
        <?php foreach($contacts as $key => $value){
            echo "<strong> $key </strong> : $value <br>";
        }
        
        
        ?>
        </p>
        </div> 













<div class="exo1">
    <h1>Exo 8:</h1>
<?php 
$personnes =[
    [ "nom" => "Ali", "age" => 20 ],
    [ "nom" => "Fatou", "age" => 22],
    [ "nom" => "Moussa", "age" => 30 ],
    
    ];

  
?>
<p>Les noms de toutes les personnes: <br>
<?php foreach ($personnes as $p) {
    echo $p["nom"] . "<br>";
  } ?>
</p>
<p> La personnes la plus agee est :
<?php 
 $max = $personnes[0];
foreach ($personnes as $p){
    if ($p["age"] > $max["age"]){
        $max = $p;
    }
}



echo $max["nom"]." ( ".$max["age"]." ans ) <br>";

?>

<?php 
$cpt=0;
foreach ($personnes as $p)
    $cpt++;
echo "Le nombre de personnes : $cpt";


?>
<br>
 </p>
 </div>













<div class="exo1">
 <h1>Exo 9:</h1>
<?php 
$etudiants = [
["nom" => "Aliou", "note" =>15   ],
["nom" => "Fatou", "note" =>8   ],
["nom" => "Awa", "note" =>16   ],
["nom" => "Modou", "note" =>5   ],
["nom" => "Saliou", "note" =>18   ],
    ];


?>
<p>Les notes de l'etudiant : 
<?php 
foreach ($etudiants as $student){
    echo "Nom :".$student["nom"] .  " - " ." Note :".$student["note"] ;
    echo "<br>";

}

?>
</p>
 <p> <strong>La moyenne de la classe :</strong>
    <?php 
    $somme = 0;
foreach ($etudiants as $student){
    $somme = $somme + $student['note'];
}
$moyenne = $somme / 5;

    echo $moyenne;
    ?>
    
 </p>

 <p>
    <strong>La meilleure note de la classe est : </strong>
    <?php 
    $maxnote = $etudiants[0];
foreach ($etudiants as $student){
    if ($student['note']> $maxnote['note']){
        $maxnote = $student;
    }
}
echo $maxnote['note'];
    
    ?>
 </p>
<p>
    Les eleves quion une note superieur ou egale a 10 sont : <br>
    <?php 
   
foreach ($etudiants as $student){
    if ($student['note'] >= 10){
        echo $student ["nom"] ." : ".$student['note']." <br> ";
    }

}

    
    ?>
 </p>

</div>






















<div class="exo1">
    <h1>Exo 10:</h1>

<p>
   <strong>Les livres du bibliotheques :</strong>  <br>
    <?php 

$livres = [
["titre" => "Solution", "Auteur" =>"Ousmane Sonko", "disponible" => true   ],
["titre" => "Une Si Longue Lettre", "Auteur" =>"Mariama Ba", "disponible" => true   ],
["titre" => "Sous L'orage", "Auteur" =>"Seydou Badian", "disponible" => false   ],
["titre" => "Pagne noir", "Auteur" =>"Bernard Dadie", "disponible" => true   ],
["titre" => "L'etranger'", "Auteur" =>"Albert Camus", "disponible" => false   ],
["titre" => "Une vie de Boy", "Auteur" =>"Ferdinand Oyono", "disponible" => true   ]

    ];

foreach ($livres as $book){
    echo $book['titre'] ."<br>";
}


?>
</p>
Bienvenu dans notre bibliotheque !
1. Afficher tous les livres
2.Afficher unique les livres disponibles
3.Compter le nommbre total de livres
4.Ajouter un nouveau livre au tableau
5.Quitter
<?php
$choix = readline("Veuillez choisir");
switch ($choix){
case 1:
    echo "<p> Tous les livres disponibles:</P>";
    foreach ($livres as $book){
    if ($book["disponible"] == true){
    echo $book['titre'] . " (".$book['Auteur'].")" ."<br>";}
    }
    case 2:
}

<br><br>
<strong>Nombres totals de livres:</strong>
<?php 
echo count($livres);

?>

<?php 
$livres[]=["titre" => "L'enfant Noir", "Auteur" =>"Camara Laye", "disponible" => true ];

?>
<br><br>
<strong>Nombres totals de livres apres ajouts:</strong>
<?php 
echo count($livres);

?>
<br> br
<strong>Livres a nouveau disponibles : <br> </strong>
    <?php 
    foreach ($livres as $book){
        echo $book['titre'] . " (".$book['Auteur'].")" ."<br>";
    }
    
    ?>

</p>

</div>

