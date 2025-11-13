<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liburu Alokairua</title>
    <style>
        .errorea { color: red; font-size: 0.9em; margin-left: 10px; }
    </style>
</head>
<body>
    <h2>Liburu Alokairua</h2>

    <form method="post" action="process.php">
        <label for="izena">Izena:</label>
        <input type="text" id="izena" name="izena" value="<?php echo isset($_GET['izenaVal']) ? htmlspecialchars($_GET['izenaVal']) : ''; ?>">
        <br><br>

        <label for="abizenak">Abizenak:</label>
        <input type="text" id="abizenak" name="abizenak" value="<?php echo isset($_GET['abizenakVal']) ? htmlspecialchars($_GET['abizenakVal']) : ''; ?>">
        <br><br>

        <label for="liburua">Liburua:</label>
        <input type="text" id="liburua" name="liburua" value="<?php echo isset($_GET['liburuaVal']) ? htmlspecialchars($_GET['liburuaVal']) : ''; ?>">
        <br><br>

        <label for="emaila">Emaila:</label>
        <input type="text" id="emaila" name="emaila" value="<?php echo isset($_GET['emailaVal']) ? htmlspecialchars($_GET['emailaVal']) : ''; ?>">
        <?php if (isset($_GET['emailaErr'])) { ?>
            <span class="errorea"><?php echo $_GET['emailaErr']; ?></span>
        <?php } ?>
        <br><br>

        <label for="alokairu_data">Alokairu data:</label>
        <input type="date" id="alokairu_data" name="alokairu_data" value="<?php echo isset($_GET['dataVal']) ? htmlspecialchars($_GET['dataVal']) : ''; ?>">
        <?php if (isset($_GET['dataErr'])) { ?>
            <span class="errorea"><?php echo $_GET['dataErr']; ?></span>
        <?php } ?>
        <br><br>

        <label for="nan">NAN:</label>
        <input type="text" id="nan" name="nan" value="<?php echo isset($_GET['nanVal']) ? htmlspecialchars($_GET['nanVal']) : ''; ?>" placeholder="12345678A">
        <?php if (isset($_GET['nanErr'])) { ?>
            <span class="errorea"><?php echo $_GET['nanErr']; ?></span>
        <?php } ?>
        <br><br>

        <input type="submit" value="Bidali">
        <button type="button" onclick="window.location='index.php'">RESET</button>
    </form>
    
</body>
</html>