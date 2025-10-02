<?php
include "conexion.php";

$nombre  = $_POST['nombre'];
$correo  = $_POST['correo'];
$empresa = !empty($_POST['empresa']) ? $_POST['empresa'] : null;
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, empresa, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombre, $correo, $empresa, $password);

if ($stmt->execute()) {
    echo "✅ Registro exitoso. <a href='login.php'>Inicia sesión</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
