<?php
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "citas_comunitarias";

$conexion = new mysqli($host, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
