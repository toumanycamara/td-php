<?php 
$T = [];
if ($_SERVER ["REQUEST_METHOD"]=="POST"){
 for ($i=0 ; $i < 8; $i++){
$T[$i]=(int) $_POST ["valeur$i"];

} for ($i=0 ; $i < 8; $i++){
echo "$T[$i] ";
}
 echo " <br>";

$max = $T[0];
for ($i=0;$i<8;$i++){
    if ($T[$i] > $max) {
    $max = $T[$i];
}
}


echo " <div>Le maximum est $max </div>";
}


?>
<form method="post">
    <?php for ($i=0 ; $i < 8; $i++):?>
        <label >saisissez une valeur</label>
        <input type="text" name="valeur<?= $i ?>"> <br> <br>
        <?php endfor; ?>
        <button type="submit"> Maximum</button>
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