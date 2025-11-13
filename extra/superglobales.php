<?php
// 🔹 SESSION
session_start(); // Siempre al inicio si usamos SESSION
$_SESSION["usuario"] = "Jon";

// 🔹 COOKIE
setcookie("colorFavorito", "Azul", time() + 3600); // dura 1 hora

// 🔹 REDIRECCIÓN PARA SIMULAR $_GET
// Solo hacemos la redirección si no vienen parámetros GET ya
if(!isset($_GET["nombre"]) || !isset($_GET["edad"])){
    $nombre = "Ane";
    $edad = 25;
    header("Location: superglobales.php?nombre=$nombre&edad=$edad");
    exit; // detener script después de header
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejemplo Superglobales PHP</title>
</head>
<body>
    <h2>1️⃣ Ejemplo $_GET</h2>
    <p>Valores en la URL:</p>
    <p>?nombre=Ane&edad=25</p>
    <?php
    if(isset($_GET["nombre"]) && isset($_GET["edad"])){
        echo "Nombre: " . $_GET["nombre"] . "<br>";
        echo "Edad: " . $_GET["edad"] . "<br>";
    }
    ?>

    <h2>2️⃣ Ejemplo $_POST</h2>
    <form method="post" action="">
        <input type="text" name="usuario" placeholder="Escribe tu nombre">
        <input type="submit" value="Enviar POST">
    </form>
    <?php
    if(isset($_POST["usuario"])){
        echo "Usuario enviado por POST: " . $_POST["usuario"];
    }
    ?>

    <h2>3️⃣ Ejemplo $_COOKIE</h2>
    <?php
    if(isset($_COOKIE["colorFavorito"])){
        echo "Color favorito guardado en cookie: " . $_COOKIE["colorFavorito"];
    }
    ?>

    <h2>4️⃣ Ejemplo $_SESSION</h2>
    <?php
    echo "Usuario guardado en SESSION: " . $_SESSION["usuario"];
    ?>

    <h2>5️⃣ Ejemplo $_SERVER</h2>
    <ul>
        <li>Script actual: <?php echo $_SERVER["PHP_SELF"]; ?></li>
        <li>Nombre del servidor: <?php echo $_SERVER["SERVER_NAME"]; ?></li>
        <li>Navegador del usuario: <?php echo $_SERVER["HTTP_USER_AGENT"]; ?></li>
        <li>Método de la petición: <?php echo $_SERVER["REQUEST_METHOD"]; ?></li>
    </ul>

    <h2>6️⃣ Ejemplo $GLOBALS</h2>
    <?php
    $numero = 10;

    function doble(){
        echo "Doble de la variable global \$numero: " . $GLOBALS["numero"] * 2;
    }

    doble();
    ?>
</body>
</html>
