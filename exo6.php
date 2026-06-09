<?php 
$T = [];
if ($_SERVER ["REQUEST_METHOD"]=="POST"){
 for ($i=0 ; $i < 10; $i++){
$T[$i]=(int) $_POST ["valeur$i"];

} for ($i=0 ; $i < 10; $i++){
echo "$T[$i] ";
}
 echo " <br>";

$cpt = 0;
for ($i=0;$i<10;$i++){
    if ($T[$i] <0) {
    $cpt++;
}
}


echo " <div>  on a $cpt valeurs negatives</div>";
}


?>
<form method="post">
    <?php for ($i=0 ; $i < 10; $i++):?>
        <label >saisissez une valeur</label>
        <input type="text" name="valeur<?= $i ?>"> <br> <br>
        <?php endfor; ?>
        <button type="submit"> valeur negatives</button>
</form>
<style>
    body {
        font-family: Arial;
        background-color: #f0f0f0;
        text-align: center;
        
        height: 400px;
        width: 25%;
        margin: 0 auto;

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
        width: 100%;
        height: 200px;
        background: black;
        border-radius: 10px;
        color:white;
        margin: 0 auto;
        display: flex;
        align-items: center;
        text-align: center;
    }

</style>