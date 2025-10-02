<?php
session_start();
include("../conexion.php");
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Traer último plan comprado
$plan_usuario = "Sin plan";
$sql = "SELECT plan FROM compras WHERE usuario_id = ? ORDER BY fecha_compra DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($plan_result);
if ($stmt->fetch()) {
    $plan_usuario = ucfirst($plan_result);
}
$stmt->close();
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Soporte y Tutoriales — TrackZen</title>
  <link rel="stylesheet" href="../styles.css" />
  <style>
    .btn {
    display: inline-block;
    padding: 10px 18px;
    background-color: #002855; /* Azul oscuro */
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: background 0.3s ease;
    }
  </style>
</head>
<body>
  <header>
    <a href="indexusers.php" class="logo" style="text-decoration:none; color:inherit;">
      <img width="70" height="50" viewBox="0 0 24 24" fill="none" src="../img/LogoTZ.jpeg" aria-hidden>
      <div>
        <div style="font-size:16px">Track<span>Zen</span></div>
        <div style="font-size:12px;color:var(--muted);margin-top:2px">Soluciones & Servicios</div>
      </div>
    </a>

    <nav>
      <a href="indexusers.php">Inicio</a>
      <a href="caracteristicas.php">Características</a>
      <a href="planes.php">Planes</a>
      <a href="blogs.php">Blogs</a>
      <a href="soporte.php" class="active">Soporte</a>
    </nav>
    <div style="display:flex;gap:12px;align-items:center">
      <h2><?php echo htmlspecialchars($_SESSION['nombre']); ?> (<?php echo $plan_usuario; ?>)</h2>
      <a href="../index.php" class="btn">Cerrar Sesión</a>
    </div>
  </header>

  <main class="container">
      <h1>Soporte y Tutoriales</h1>
      <p class="muted">Encuentra toda la ayuda que necesitas para aprovechar al máximo TrackZen.</p>
    
      <div class="grid-3">
    
        <div class="card">
          <h2>📚 Centro de ayuda en línea</h2>
          <p>Resuelve tus dudas de forma rápida con nuestro buscador de temas frecuentes y artículos detallados sobre configuración y buenas prácticas.</p>
          <a href="#" class="btn">Ir al centro de ayuda</a>
        </div>
    
        <div class="card">
          <h2>👥 Área de clientes</h2>
          <p>Accede a manuales, actualizaciones exclusivas y un chat de soporte técnico disponible para nuestros clientes registrados.</p>
          <a href="#" class="btn">Acceder al área</a>
        </div>
      </div>
    
  </main>  
    
  <footer>
    <div class="container footer-grid">
      <div><strong>TrackZen</strong></div>
      <div class="muted">© 2025 TrackZen · Todos los derechos reservados</div>
    </div>
  </footer>
</body>
</html>
