<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "proyecto_mvc";

// Crear conexión
$conn = mysqli_connect($host, $user, $pass, $db);

// Verificar conexión
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>