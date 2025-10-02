<?php
session_start();
include("../conexion.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$plan = strtolower($_POST['plan'] ?? '');

// Lista de planes disponibles
$precios = [
    'basico' => 10000,
    'premium' => 25000,
    'empresarial' => 50000
];

// Validamos que el plan exista en la lista
if (!array_key_exists($plan, $precios)) {
    die("❌ El plan seleccionado no existe."); 
}
$precio = $precios[$plan];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Confirmar compra</title>
<link rel="stylesheet" href="../styles.css">
</head>
<body>

<div class="form-wrapper">
  <div class="card" style="max-width:500px; width:100%;">
    <h2>Compra del plan: <?= ucfirst($plan) ?></h2>
    <p><strong>Precio:</strong> $<?= number_format($precio,0,",",".") ?></p>

    <form action="procesar_compra.php" method="POST">
        <input type="hidden" name="plan" value="<?= $plan ?>">
        <input type="hidden" name="precio" value="<?= $precio ?>">

        <label for="metodo">Método de pago:</label>
        <select id="metodo" name="metodo" required>
            <option value="Tarjeta">Tarjeta</option>
            <option value="Nequi">Nequi</option>
            <option value="Bancolombia">Bancolombia</option>
        </select>

        <label for="documento">Documento del comprador:</label>
        <input type="text" id="documento" name="documento" required>

        <label for="comentarios">Comentarios:</label>
        <textarea id="comentarios" name="comentarios" rows="3"></textarea>

        <div class="btn-group">
          <button type="submit" class="btn">Confirmar Compra</button>
        </div>
        <div class="btn-group">
          <a href="planes.php" class="btn">Volver</a>
        </div>
        
    </form>
  </div>
</div>

</body>
</html>
