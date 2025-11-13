<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ariketa 8</h1>
    <?php
        require_once "Klaseak/Atal_1/Ikaslea.php"; // Objeto normal

        require_once "Klaseak/Atal_2/Produktua.php";// Objeto normal

        require_once "Klaseak/Atal_3/Liburua.php";          //
        require_once "Klaseak/Atal_3/LiburuKatalogoa.php";

        require_once "Klaseak/Atal_4/IkaslePertsona.php";   // Abstracto
        require_once "Klaseak/Atal_4/IrakaslePertsona.php";

        require_once "Klaseak/Atal_5/Animaliak.php";         //Interfaz
    ?>



<!--ATAL 1-->
    <h2>Ariketa 8.1</h2>
    <?php
        $ikaslea = new Ikaslea("Asier", ["Matematika" => 7, "Euskara" => 9, "Historia" => 8]);
        $ikaslea->getIzena();
        $ikaslea->erakutsi_notak();
        $ikaslea->bataz_bestekoa();
    ?>

    <h2>Ariketa 8.2</h2>
    <?php
        $produktua = new Produktua("Ordenagailua", 500);
        $produktua->aukeratu(3);
    ?>
    


<!--ATAL 2-->
    <h2>Ariketa 8.3</h2>
    <?php
        $lib1 = new Liburua("El Quijote", "Cervantes");
        $lib2 = new Liburua("1984", "Orwell");
        $lib3 = new Liburua("Hobbit", "Tolkien");

        $katalogoa = new LiburuKatalogoa();
        $katalogoa->gehitu($lib1);
        $katalogoa->gehitu($lib2);
        $katalogoa->gehitu($lib3);
        $katalogoa->katalogoaBistaratu();

    ?>



<!--ATAL 3-->
    <h2>Ariketa 8.4</h2>
    <h3>Pertsona</h3>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        Izen-abizenak: <input type="text" name="izenabizen"><br>
        Zeregina:
        <select name="rola">
            <option value="ikaslea">Ikaslea</option>
            <option value="irakaslea">Irakaslea</option>
        </select>
        <input type="submit" value="Bidali">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rola'])) {
            $izenabizen = $_POST['izenabizen'];
            $rola = $_POST['rola'];

            if ($rola == "ikaslea") {
                $p = new IkaslePertsona($izenabizen, "ikaslea");
            } else {
                $p = new IrakaslePertsona($izenabizen, "irakaslea");
            }
            $p->aurkeztu();
        }
    ?>



<!--ATAL 4-->
    <h2>Ariketa 8.5</h2>
    <h3>Animaliak</h3>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        Aukeratu animali bat:
        <select name="animalia">
            <option value="txakurra">Txakurra</option>
            <option value="katua">Katua</option>
        </select>
        <input type="submit" value="Esan">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['animalia'])) {
            if ($_POST['animalia'] == "txakurra") {
                $a = new Txakurra();
            } else {
                $a = new Katua();
            }
            $a->esan();
        }
    ?>
    
</body>
</html>