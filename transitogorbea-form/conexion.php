<?php
    $host = "localhost";
    $bd = "munigorbea_tto";
    $usuario = "root";
    $contrasena = "";

$conexion = new mysqli($host, $usuario, $contrasena, $bd);

if ($conexion->connect_error) {
    die("Error al conectar con la base de datos: " . $conexion->connect_error);
}

?>