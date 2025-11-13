<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ariketa 06</title>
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

    <h1>Ariketa 06</h1>

    <h2>1. ATALA</h2>
    <?php 
        function batuketa ($zbk){
            $totala = 0;
            foreach($zbk as $zb){
                $totala += $zb;
            }
            return $totala;
        }

        echo "Zenbakien batura: " . batuketa([4, 8, 15, 16, 23, 42]);
    ?>


    <h2>2. ATALA</h2>
    <?php 
        function arrayMerge($array1, $array2){
            $arrayMerge = array_merge($array1, $array2);
            echo "Bi array batera: " . implode(", ", $arrayMerge);
        }

        arrayMerge([1, 3, 5, 7, 9], [2, 4, 6, 8]);
    ?>


    <h2>3. ATALA</h2>
    <?php 
        $ikasleek = [
            ["ikaslea" => "Jon", "nota" => 8],
            ["ikaslea" => "Ane", "nota" => 9],
            ["ikaslea" => "Markel", "nota" => 7],
        ];

        function mostrarTabla($ikasleek){
            echo "<table>";
                echo "<tr>";
                    echo "<th>Izena</th>";
                    echo "<th>Nota</th>";
                echo "</tr>";

                foreach($ikasleek as $ikasle){
                    echo "<tr>";
                        echo "<td>" . $ikasle["ikaslea"] . "</td>";
                        echo "<td>" . $ikasle["nota"] . "</td>";
                    echo "</tr>";
                }

            echo "</table>";
        }

        mostrarTabla($ikasleek);
    ?>


    <h2>4. ATALA</h2>
    <?php  
        function faktorial(){
            $zbk = rand (1, 10);
            $faktorial = 1;
            echo "Zenbakia: $zbk";
            echo "<ul>";
                for($i = 0; $i < $zbk; $i++){
                    echo "<li> $faktorial x " . ($i+1) . " = " . $faktorial*($i+1) . "</li>";
                    $faktorial *= ($i+1);
                }
            echo "</ul>";
            echo "!$zbk=$faktorial";
        }

        faktorial();
    ?>
</body>
</html>