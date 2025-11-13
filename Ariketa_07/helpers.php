<?php
function balidatuEmail($email) {
    $arroba = strpos($email, "@"); //devuelve el indice de "@", y si no hay devuelve false
    if ($arroba === false){
        return false;
    } 
    return true;
}

function balidatuNAN($nan) {
    $letrak = ["T", "R", "W", "A", "G", "M", "Y", "F", "P", "D", 
                "X", "B", "N", "J", "Z", "S", "Q", "V", "H", "L", 
                "C", "K", "E", ];
    if (!preg_match("/^[0-9]{8}[A-Z]$/", $nan)){ //Comprueba si la cadena $nan cumple con la expresion regular
        return [false, "Ezin da utzik egon"];
    } 
    $zenb = substr($nan,0,8); //Extrae parte de una cadena desde el indice 0  y 8 caracteres vamos hasta el indice 0
    $letra = substr($nan,8); //Extrae desde 8 hasta el final
    $letraZuzena = $letrak[$zenb % 23];
    return [$letra === $letraZuzena, $letraZuzena];
}

function itzuledataKal($alokairu_data) {
    $itzulketa = date('Y-m-d', strtotime($alokairu_data . ' +10 days')); // day o days o weeb o weeks o month o months o year o years
    return $itzulketa;
}