<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ariketa 04</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
            text-align: center;
        }
        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <h1>ARIKETA 04</h1>

    <h2>1. ATALA</h2>
    <?php 
    $zenbakia = [];
    for($i = 0; $i < 5; $i++){
        $zenbakia[] = rand(1, 100); 
    }
    ?>
    <table>
        <tr>
            <th>1. zenbakia</th>
            <th>2. zenbakia</th>
            <th>3. zenbakia</th>
            <th>4. zenbakia</th>
            <th>5. zenbakia</th>
        </tr>
        <tr>
            <?php 
            foreach($zenbakia as $numero) {
                echo "<td>$numero</td>";
            }
            ?>
        </tr>
        <tr>
            <?php 
            $total = array_sum($zenbakia);
            echo "<td>$total</td>";
            ?>
        </tr>
    </table>


    <h2>2. ATALA</h2>
    <?php 
    $herrialdeak = ["EH", "Frantzia", "Alemania", "Italia"];
    sort($herrialdeak);
    ?>
    <table>
        <tr>
            <th>1. herrialdea</th>
            <th>2. herrialdea</th>
            <th>3. herrialdea</th>
            <th>4. herrialdea</th>
        </tr>
        <tr>
            <?php 
            foreach($herrialdeak as $herria){
                echo "<td>$herria</td>";
            }
            ?>
        </tr>
    </table>


    <h2>3. ATALA</h2>
    <?php 
    $zenbakiak = [];
    for ($i = 0; $i < 6; $i++){
        $zenbakiak[] = rand(1, 100);
    }
    ?>
    <table>
        <tr>
            <th>Zenbakia</th>
            <th>Bikoitia</th>
        </tr>
        <?php 
        foreach($zenbakiak as $zbk){
            echo "<tr>";
            echo "<td>$zbk</td>";

            if(($zbk % 2) == 0){
                echo "<td>BAI</td>";
            } else {
                echo "<td>EZ</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
    
</body>
</html>