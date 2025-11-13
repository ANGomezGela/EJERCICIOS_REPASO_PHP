<?php
require_once 'klaseak/DB.php';
require_once 'klaseak/Taldea.php';
require_once 'helpers.php';

$db = new DB();
$db->konektatu();
$taldeDB = new Taldea($db);
$gogokoTaldea = getGogokoTaldea();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['gogokoena_id'])) {
        setGogokoTaldea($_POST['gogokoena_id']);
        $gogokoTaldea = $_POST['gogokoena_id'];
    }

    if (!empty($_POST['puntuak_id']) && isset($_POST['puntuak'])) {
        $id = $_POST['puntuak_id'];
        $puntuak = intval($_POST['puntuak']);
        $taldeDB->updatePuntuak($id, $puntuak);
        header("Location: index.php");
        exit();
    }


    if (!empty($_POST['izena']) && isset($_POST['puntuakBerria'])) {
        $izena = htmlspecialchars($_POST['izena']);
        $puntuak = intval($_POST['puntuakBerria']);
        $taldeDB->sortuTaldea($izena, $puntuak);
        header("Location: index.php");
        exit();
    }

    if (!empty($_POST['ezabatuTalde_id'])) {
        $id = intval($_POST['ezabatuTalde_id']);
        $taldeDB->ezabatuTaldea($id);
        if ($gogokoTaldea == $id) {
            setGogokoTaldea(null);
            $gogokoTaldea = null;
        }
        header("Location: index.php");
        exit();
    }
}

$taldeak = $taldeDB->getAllTaldeak();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Hackathon Taldeak</title>
</head>

<body>
    <h1>Taldeak</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Izena</th>
            <th>Puntuak</th>
            <th>Ekintzak</th>
        </tr>
        <?php foreach ($taldeak as $talde): ?>
            <tr>
                <td><?= $talde['id'] ?></td>
                <td><a href="partaideakView.php?taldeId=<?= $talde['id'] ?>"><?= $talde['izena'] ?></a></td>
                <td>
                    <form method="POST" action="index.php" style="display:inline;">
                        <input type="number" name="puntuak" value="<?= $talde['puntuak'] ?>" style="width:50px;">
                        <input type="hidden" name="puntuak_id" value="<?= $talde['id'] ?>">
                        <button type="submit">Aldatu</button>
                    </form>
                </td>
                <td>
                    <form method="POST" action="index.php" style="display:inline;" onsubmit="return confirm('Ezabatu?');">
                        <input type="hidden" name="ezabatuTalde_id" value="<?= $talde['id'] ?>">
                        <button type="submit">Ezabatu</button>
                    </form>

                    <form method="POST" action="index.php" style="display:inline;">
                        <input type="hidden" name="gogokoena_id" value="<?= $talde['id'] ?>">
                        <button type="submit">Gogokoena</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Talde berria sortu</h2>
    <form method="POST" action="index.php">
        <label for="izena">Izena:</label>
        <input type="text" name="izena" id="izena" required>
        <label for="puntuakBerria">Puntuak:</label>
        <input type="number" name="puntuakBerria" id="puntuakBerria" value="0" required>
        <button type="submit">Sortu</button>
    </form>

    <?php
    $gogokoTaldea = getGogokoTaldea();
        if (!empty($gogokoTaldea)){
            $favTalde = $taldeDB->getTaldeaById($gogokoTaldea);
            echo "<p style='color:blue;'>Talde hau da zure gogokoa:" . $favTalde['izena'] . "</p>";
        }
    ?>
</body>

</html>