<?php
require 'klaseak/DB.php';
require 'klaseak/Taldea.php';
require 'klaseak/Partaideak.php';
require 'helpers.php';

$db = new DB();
$db->konektatu();
$taldeDB = new Taldea($db);
$partaideDB = new Partaideak($db);

$taldeId = $_GET['taldeId'] ?? 0;
$talde = $taldeDB->getTaldeaById($taldeId);
$partaideak = $partaideDB->getAllByTalde($taldeId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $izena = htmlspecialchars($_POST['izena']);
    $herrialdea = htmlspecialchars($_POST['herrialdea']);

    if (!empty($izena) && !empty($herrialdea)) {
        $partaideDB->sortuPartaide($izena, $herrialdea, $taldeId);
        header("Location: partaideakView.php?taldeId=$taldeId");
        exit();
    }

    if (!empty($_POST['ezabatuPartaide_id'])) {
        $id = intval($_POST['ezabatuPartaide_id']);
        $taldeId = intval($_POST['taldeId']);
        $partaideDB->ezabatuPartaide($id);
        header("Location: partaideakView.php?taldeId=$taldeId");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Partaideak - <?= $talde['izena'] ?></title>
</head>

<body>
    <h1><?= $talde['izena'] ?> taldeko partaideak</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Izena</th>
            <th>Herrialdea</th>
            <th>Ekintzak</th>
        </tr>
        <?php foreach ($partaideak as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['izena'] ?></td>
                <td><?= $p['herrialdea'] ?></td>
                <td>
                    <form method="POST" action="partaideakview.php?taldeId=<?= $taldeId ?>" style="display:inline;" onsubmit="return confirm('Ezabatu?');">
                        <input type="hidden" name="ezabatuPartaide_id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="taldeId" value="<?= $taldeId ?>">
                        <button type="submit">Ezabatu</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Partaide berria sortu</h2>
    <form method="POST" action="partaideakView.php?taldeId=<?= $taldeId ?>">
        <label for="izena">Izena:</label>
        <input type="text" name="izena" id="izena" required>
        <label for="herrialdea">Herrialdea:</label>
        <input type="text" name="herrialdea" id="herrialdea" required>
        <button type="submit">Sortu</button>
    </form>

    <br><br>
    <form action="index.php" method="get">
        <button type="submit">Itzuli Taldeak orrira</button>
    </form>

    <?php
    $gogokoTaldea = getGogokoTaldea();
        if (!empty($gogokoTaldea) && $gogokoTaldea == $taldeId){
            echo "<p style='color:blue;'>Talde hau da zure gogokoa:" . $talde['izena'] . "</p>";
        }
    ?>

</body>

</html>