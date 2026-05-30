<?php

$servidor = "sql200.infinityfree.com";
$usuario = "if0_42051593";
$contrasena = "xOZ4vokCeF49";
$basedatos = "if0_42051593_sitio_personal";

$conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos.");
}

?>