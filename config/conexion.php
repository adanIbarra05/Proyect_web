<?php
$conexion = mysqli_connect("localhost", "root", "", "agenda_web");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>