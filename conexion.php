<?php
$host = "localhost";
$user = "root";   // cambia si usas otro usuario
$pass = "";       // tu contraseña de MySQL
$db   = "trackzen";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
