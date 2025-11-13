<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ariketa 05</title>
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
    <h1>ARIKETA 05</h1>

    <h2>1. ATALA</h2>
    <?php 
        $idazleak = [
            ["izena" => "Harry Potter", "autorea" => "J.K. Rowling"], 
            ["izena" => "Game of Thrones", "autorea" => "George R.R. Martin"], 
            ["izena" => "The Hobbit", "autorea" => "J.R.R. Tolkien"]
        ];
        foreach($idazleak as $idazlea){
            echo "Libro: " . $idazlea["izena"] . "<br>Autor: " . $idazlea["autorea"];
            echo "<br><br>";
        }
    ?>


    <h2>2. ATALA</h2>
    <?php 
        $ikasleek = [
            ["ikaslea" => "Jon", "nota" => 8],
            ["ikaslea" => "Ane", "nota" => 9],
            ["ikaslea" => "Markel", "nota" => 7]
        ];

        $media = 0;
        for($i = 0; $i < count($ikasleek); $i++){
            $media += $ikasleek[$i]["nota"];
        }
        $media /= count($ikasleek);
        echo "Ikasleen batazbestekoa: $media";
    ?>



    <h2>3. ATALA</h2>
    <?php 
        $ikasleek = [
            ["ikaslea" => "Jon", "nota" => 8],
            ["ikaslea" => "Ane", "nota" => 6],
            ["ikaslea" => "Markel", "nota" => 3]
        ];
        foreach($ikasleek as $ikasle){
            if($ikasle["nota"] < 5){
                echo $ikasle["ikaslea"] . "nota txarra dauka: " . $ikasle["nota"];
            } elseif ($ikasle["nota"] >= 5 && $ikasle["nota"] < 7) {
                echo $ikasle["ikaslea"] . " nota ona dauka: " . $ikasle["nota"];
            } else {
                echo $ikasle["ikaslea"] . " nota oso ona dauka: " . $ikasle["nota"];
            }
            echo "<br>";
        }

    ?>


    <h2>4. ATALA</h2>
    <?php 
        $ikasleak = [
            ["izena" => "Asier", "abizena" => "Gomez", "telefonoa" => 789123452, "adina" => 20],
            ["izena" => "Nicolas", "abizena" => "Arrue", "telefonoa" => 123456789, "adina" => 19],
            ["izena" => "Pedro", "abizena" => "Picapiedra", "telefonoa" => 987654321, "adina" => 21]
        ];
    ?>
    <table>
        <tr>
            <th>izena</th>
            <th>abizena</th>
            <th>telefonoa</th>
            <th>adina</th>
        </tr>
        <?php 
            foreach($ikasleak as $ikasle){
                echo "<tr>";
                echo "<td>" . $ikasle["izena"] . "</td>";
                echo "<td>" . $ikasle["abizena"] . "</td>";
                echo "<td>" . $ikasle["telefonoa"] . "</td>";
                echo "<td>" . $ikasle["adina"] . "</td>";
                echo "</tr>";
            }
        ?>
    </table>


    <h2>5. ATALA</h2>
    <?php 
        $ikasleak = [
            ["izena" => "Asier", "abizenak" => ["Gomez", "Arrue"], "telefonoak" => [789123452, 456789123], "adina" => 20, "notak" => ["mate" => 9, "fisica" => 8, "dibujoTecnico" => 10]],
            ["izena" => "Nicolas", "abizenak" => ["Arrue", "Gomez"], "telefonoak" => [123456789, 654321987], "adina" => 19, "notak" => ["mate" => 7, "fisica" => 6, "dibujoTecnico" => 3]],
            ["izena" => "Pedro", "abizenak" => ["Pica", "Piedra"], "telefonoak" => [987654321, 987321654], "adina" => 21, "notak" => ["mate" => 4, "fisica" => 7, "dibujoTecnico" => 8]]
        ];
    ?>
    <table>
        <tr>
            <th>izena</th>
            <th>1. abizena</th>
            <th>2. abizena</th>
            <th>1. telefonoa</th>
            <th>2. telefonoa</th>
            <th>adina</th>
            <th>mate</th>
            <th>fisica</th>
            <th>dibujo tecnico</th>
        </tr>
        <?php 
            foreach($ikasleak as $ikasle){
                echo "<tr>";
                echo "<td>" . $ikasle["izena"] . "</td>";
                echo "<td>" . $ikasle["abizenak"][0] . "</td>";
                echo "<td>" . $ikasle["abizenak"][1] . "</td>";
                echo "<td>" . $ikasle["telefonoak"][0] . "</td>";
                echo "<td>" . $ikasle["telefonoak"][1] . "</td>";
                echo "<td>" . $ikasle["adina"] . "</td>";
                echo "<td>" . $ikasle["notak"]["mate"] . "</td>";
                echo "<td>" . $ikasle["notak"]["fisica"] . "</td>";
                echo "<td>" . $ikasle["notak"]["dibujoTecnico"] . "</td>";
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>
