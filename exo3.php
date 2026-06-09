<?php
if ($_SERVER["REQUEST_METHOD"]== "POST"){
$T=[];
for($i=0;$i < 5; $i++){
    $T[$i]=(int)$_POST["valeur$i"];

}
for($i=0;$i < 5; $i++){
echo "$T[$i] ";

}
echo "<br>";
$Somme = 0;
for($i=0;$i < 5; $i++){
$Somme = $Somme + $T[$i] ;   

}
$moyenne = $Somme / 5;
echo " Moyenne : $moyenne";

} ?>
<form method="post">
<?php for($i=0;$i < 5; $i++) : ?>
    <label >saisir une valeur </label>
    <input type="text" name="valeur<?=   $i ?>"><br><br>
    <?php endfor; ?>
    <button type="submit">Afficher</button>

</form>
<style>
    body {
        font-family: Arial;
        background-color: #f0f0f0;
        text-align: center;
        width: 100%;
        height: 400px;
    }
    form {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        width: 300px;
        margin: auto;
    }
    input {
        padding: 5px;
        margin: 5px;
        width: 200px;
    }
    button {
        background-color: orange;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    div{
        width: 30%;
        height: 200px;
        background: black;
        border-radius: 10px;
        color:white;
        margin: auto;
        display: flex;
        align-items: center;
    }

</style>