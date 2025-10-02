<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
$plan = $_GET['plan'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Compra Confirmada</title>
<link rel="stylesheet" href="../styles.css">
</head>
<body>
<div class="container" style="max-width:600px;margin:50px auto;text-align:center;">
  <h2>¡Compra confirmada!</h2>
  <p>Gracias <?= htmlspecialchars($_SESSION['nombre']); ?>, has adquirido el plan <strong><?= ucfirst($plan) ?></strong>.</p>
  <a href="planes.php" class="btn">Volver a Planes</a>
</div>
</body>
</html>
