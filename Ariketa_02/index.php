<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ariketa 02</title>
</head>

<body>
    <h1>ARIKETA 02</h1>

    <h2>1. ATALA</h2>
    <?php
        $eguna = date("N");

        if ($eguna == 1) {
            echo "Astelehena";
        } elseif ($eguna == 2) {
            echo "Asteartea";
        } elseif ($eguna == 3) {
            echo "Asteazkena";
        } elseif ($eguna == 4) {
            echo "Osteguna";
        } elseif ($eguna == 5) {
            echo "Ostirala";
        } elseif ($eguna == 6) {
            echo "Larunbata";
        } elseif ($eguna == 7) {
            echo "Igandea";
        }

    ?>

    <h2>2. ATALA</h2>
    <?php
        $nota = "B"; //A, B, C, D, F

        switch ($nota) {
            case "A":
                echo "Oso ondo";
                break;
            case "B":
                echo "Ondo";
                break;
            case "C":
                echo "Nahiko";
                break;
            case "D":
                echo "Gutxi";
                break;
            case "F":
                echo "Oso gutxi";
                break;
            default:
                echo "Sartu duzuna ez da nota batekoa.";
        }
    ?>


    <h2>3. ATALA</h2>
    <?php 
    $zbk = rand(0,30);
    if ($zbk < 10){
        echo "$zbk 0 eta 10 ren artean dago.";
    } elseif ($zbk >= 10 && $zbk <20) {
        echo "$zbk 10 eta 20 ren artean dago.";
    } else {
        echo "$zbk 20 eta 30 ren artean dago.";
    }
    ?>
</body>

</html>