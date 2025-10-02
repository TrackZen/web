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
  <title>Características — TrackZen</title>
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

  <nav aria-label="Menú principal">
    <a href="indexusers.php">Inicio</a>
    <a href="caracteristicas.php" class="active">Características</a>
    <a href="planes.php">Planes</a>
    <a href="blogs.php">Blogs</a>
    <a href="soporte.php">Soporte</a>
  </nav>

  <div style="display:flex;gap:12px;align-items:center">
      <h2><?php echo htmlspecialchars($_SESSION['nombre']); ?> (<?php echo $plan_usuario; ?>)</h2>
      <a href="../index.php" class="btn">Cerrar Sesión</a>
    </div>
</header>

<main class="container">
  <h1>Características principales de TrackZen</h1>
  <p class="muted">Descubre los beneficios que hacen de TrackZen la mejor solución de gestión de bases de datos para tu empresa.</p>

  <div class="grid-3">
    <div class="card">
      <h2>⚡ Rendimiento optimizado</h2>
      <p>TrackZen está diseñado para manejar grandes volúmenes de datos sin afectar la velocidad. Su motor de consultas avanzadas permite respuestas en milisegundos incluso con millones de registros.</p>
    </div>

    <div class="card">
      <h2>🔒 Seguridad avanzada</h2>
      <p>Protege tu información con cifrado de extremo a extremo, autenticación multifactor y copias de seguridad automáticas. La seguridad es nuestra máxima prioridad.</p>
    </div>

    <div class="card">
      <h2>☁️ Acceso en la nube</h2>
      <p>Accede a tu base de datos desde cualquier lugar y dispositivo. Nuestro servicio en la nube garantiza disponibilidad 24/7 y escalabilidad sin límites.</p>
    </div>
  </div>

  <div class="grid-3">
    <div class="card">
      <h2>📊 Panel de análisis</h2>
      <p>Obtén reportes visuales y estadísticas en tiempo real. Transforma tus datos en información clara y útil para tomar decisiones más inteligentes.</p>
    </div>

    <div class="card">
      <h2>🛠️ Fácil integración</h2>
      <p>Compatible con múltiples lenguajes y frameworks como PHP, Java, Python y Node.js. Conecta DBPro fácilmente con tus aplicaciones existentes.</p>
    </div>

    <div class="card">
      <h2>👥 Colaboración en equipo</h2>
      <p>Permite que varios usuarios trabajen en la misma base de datos con roles y permisos personalizados, manteniendo un control total sobre el acceso.</p>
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