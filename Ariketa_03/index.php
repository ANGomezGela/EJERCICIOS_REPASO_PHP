<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ariketa 03</title>
</head>
<>
    <h1>ARIKETA 03</h1>
    
    <h2>1. ATALA</h2>
    <?php 
    $baturaTotal = 0;
    $i = 0;
    while ($i < 10){
        $baturaTotal += rand(1, 10);
        $i++;
    }
    echo "Hamar zenbakien gehiketa: $baturaTotal";
    ?>

    
    <h2>2. ATALA</h2>
    <?php
    $biderTotal = 1;
    for($i=0; $i < 5; $i++) {
        $biderTotal = $biderTotal * ($i +1);
    }
    echo "!5 = $biderTotal";
    ?>


    <h2>3. ATALA</h2>
    <?php 
    $zbk = 0;
    do{
        $zbk += 3;
        echo "$zbk ";
    } while ($zbk < 30);
    ?>


    <h2>4. ATALA</h2>
    <?php 
    $herrialdeak = array("EH", "Freantzia", "Alemania", "Italia");
    foreach($herrialdeak as $herria){
        echo "$herria <br>";
    }
    ?>


    <h2>5. ATALA</h2>
    <?php 
    $cont = 0;
    for($i = 2; $i < 101; $i++){
        $primo = true;
        for($u = 2; $u < ($i-1); $u++){
            if(($i%$u) == 0){
                $primo = false;
            }
        }
        if($primo){
            echo "$i ";
            $cont++;
        }
    }
    echo "<br>";
    echo "Kopurua: $cont";
    ?>
</body>
</html>