<?php
session_start();
include("../conexion.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_SESSION['id'];
    $plan = $_POST['plan'];
    $precio = $_POST['precio'];
    $metodo = $_POST['metodo'];
    $documento = $_POST['documento'];
    $comentarios = $_POST['comentarios'];

    $sql = "INSERT INTO compras (usuario_id, plan, precio, metodo_pago, documento, comentarios) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("isdsss", $usuario_id, $plan, $precio, $metodo, $documento, $comentarios);
        if ($stmt->execute()) {
            header("Location: confirmacion.php?plan=" . urlencode($plan));
            exit();
        } else {
            echo "Error al guardar la compra: " . $stmt->error;
        }
    } else {
        echo "Error en la consulta: " . $conn->error;
    }
}
$conn->close();
?>
