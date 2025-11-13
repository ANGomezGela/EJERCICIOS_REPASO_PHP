<?php
session_start();

function setGogokoTaldea($id) {
    setcookie("gogoko_taldea", $id, time() + 3600 * 24 * 30); // 30 días
    $_SESSION['gogoko_taldea'] = $id;
}

function getGogokoTaldea() {
    if (isset($_SESSION['gogoko_taldea'])) {
        return $_SESSION['gogoko_taldea'];
    } elseif (isset($_COOKIE['gogoko_taldea'])) {
        return $_COOKIE['gogoko_taldea'];
    } else {
        return null;
    }
}
