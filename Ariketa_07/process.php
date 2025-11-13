<?php
require_once "helpers.php";

$izena = htmlspecialchars($_POST['izena']) ?? "";
$abizenak = htmlspecialchars($_POST['abizenak']) ?? "";
$liburua = htmlspecialchars($_POST['liburua']) ?? "";
$emaila = htmlspecialchars($_POST['emaila']) ?? "";
$alokairu_data = htmlspecialchars($_POST['alokairu_data']) ?? "";
$nan = htmlspecialchars(strtoupper($_POST['nan']) ?? "");//Pone en mayusculas las letras

$erroreak = [];
$valores = [
    "izenaVal" => $izena,
    "abizenakVal" => $abizenak,
    "liburuaVal" => $liburua,
    "emailaVal" => $emaila,
    "dataVal" => $alokairu_data,
    "nanVal" => $nan
];

if (!balidatuEmail($emaila)){
    $erroreak['emailaErr'] = "Emaila ez da zuzena.";
} 

if (empty($alokairu_data)){
    $erroreak['dataErr'] = "Alokairu data sartu behar da.";
} 

list($nanZuzena, $letraZuzena) = balidatuNAN($nan);
if (!$nanZuzena) {
    $erroreak['nanErr'] = "NAN okerra. Zuzena: " . $letraZuzena;
}

if (!empty($erroreak)) {
    $query = array_merge($erroreak, $valores);
    $url = "index.php?" . http_build_query($query);
    header("Location: $url");
    exit;
}

$itzulketa = itzuledataKal($alokairu_data);


echo "<h2>Alokairua zuzen burutu da!</h2>";
echo "<p>Erabiltzailea: $izena $abizenak</p>";
echo "<p>Liburua: $liburua</p>";
echo "<p>Email: $emaila</p>";
echo "<p>Alokairu data: $alokairu_data</p>";
echo "<p>Itzulketa data: $itzulketa </p>"; 
echo "<p>NAN zuzena: $nan</p>"; 

echo '<form action="index.php" method="get">
        <button type="submit">Itzuli Formularioara</button>
      </form>';