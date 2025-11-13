<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ariketa 01</title>
</head>

<body>
    <h1>ARIKETA 01</h1>

    <h2>1. ATAL</h2>

    <?php
    // Aldagai sortzen dugu
    $zenbakia = 1;
    echo "Zenbakia: $zenbakia  ";
    ?>


    <h2>2. ATAL</h2>

    <?php
    $zenbakia = 6;
    if ($zenbakia < 10) {
        echo "$zenbakia hamar baino txikiagoa da.";
    } elseif ($zenbakia == 10) {
        echo "$zenbakia berdina da.";
    } else {
        echo "$zenbakia hamar baino handiagoa da.";
    }
    ?>


    <h2>3. ATAL</h2>

    <?php
    $erosketa = 1;
    if ($erosketa > 10) {
        echo "Egin duzun erosketa 10€ baino handiagoa da.";
    } else {
        echo "Egin duzun erosketa 10€ baino txikiagoa da.";
    }
    ?>


    <h2>4. ATAL</h2>

    <?php
    $pinOna = 4444;
    $sartukoPin = 4444;
    if ($pinOna == $sartukoPin) {
        echo "Pin zuzena da.";
    } else {
        echo "Pin okerra da.";
    }
    ?>


    <h2>5. ATAL</h2>

    <?php
    $baimendutako_mezua;
    $adina = 17;
    if($adina > 18){
        $baimendutako_mezua = "Gure lokalera sartu zaitezke.";
    } else {
        $baimendutako_mezua = "Ezin zara sartu.";
    }
    echo $baimendutako_mezua;
    ?>

</body>

</html>