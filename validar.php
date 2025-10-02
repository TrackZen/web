<?php
session_start();
include "conexion.php";

$correo   = $_POST['correo'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, nombre, password FROM usuarios WHERE correo=? LIMIT 1");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['id'] = $row['id'];
        $_SESSION['nombre'] = $row['nombre'];
        header("Location: Users/indexusers.php");
        exit;
    } else {
        echo "❌ Contraseña incorrecta.";
    }
} else {
    echo "❌ Usuario no encontrado.";
}

$stmt->close();
$conn->close();
?>
