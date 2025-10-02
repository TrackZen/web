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
  <title>Blog — TrackZen</title>
  <meta name="description" content="Artículos y consejos sobre gestión de inventarios, optimización de procesos y tecnología en la nube." />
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
      <a href="caracteristicas.php">Características</a>
      <a href="planes.php">Planes</a>
      <a href="blogs.php">Blogs</a>
      <a href="soporte.php">Soporte</a>
    </nav>

    <div style="display:flex;gap:12px;align-items:center">
      <h2><?php echo htmlspecialchars($_SESSION['nombre']); ?> (<?php echo $plan_usuario; ?>)</h2>
      <a href="../index.php" class="btn">Cerrar Sesión</a>
    </div>
  </header>

  <main class="blog-container">
    <h1>Nuestro Blog</h1>

    <div class="blog-grid">
      <!-- Artículo 1 -->
      <div class="blog-card">
        <h2>5 errores comunes en el control de inventario</h2>
        <p>Descubre cuáles son los errores más frecuentes al gestionar inventarios y cómo evitarlos con prácticas simples y tecnología adecuada.</p>
        <a class="btn" href="Blogs/blog1.php">Leer más</a>
      </div>

      <!-- Artículo 2 -->
      <div class="blog-card">
        <h2>Excel vs Software de Inventarios en la nube</h2>
        <p>¿Aún usas hojas de cálculo para controlar tu inventario? Compara las ventajas y limitaciones frente a un software en la nube.</p>
        <a class="btn" href="Blogs/blog2.php">Leer más</a>
      </div>

      <!-- Artículo 3 -->
      <div class="blog-card">
        <h2>Cómo evitar pérdidas de mercancía con tecnología</h2>
        <p>Las pérdidas de stock afectan directamente tus ganancias. Aprende cómo reducirlas con herramientas modernas y alertas inteligentes.</p>
        <a class="btn" href="Blogs/blog3.php">Leer más</a>
      </div>

      <!-- Artículo 4 -->
      <div class="blog-card">
        <h2>Beneficios de un sistema de inventario en tiempo real</h2>
        <p>Conoce cómo el acceso inmediato a la información de tu inventario mejora la toma de decisiones, reduce errores y aumenta la eficiencia operativa.</p>
        <a class="btn" href="Blogs/blog4.php">Leer más</a>
      </div>

      <!-- Artículo 5 -->
      <div class="blog-card">
        <h2>Cómo optimizar el espacio en tu almacén</h2>
        <p>Un almacén bien organizado no solo ahorra espacio, también agiliza procesos y reduce costos. Descubre estrategias efectivas de optimización.</p>
        <a class="btn" href="Blogs/blog5.php">Leer más</a>
      </div>

      <!-- Artículo 6 -->
      <div class="blog-card">
        <h2>Tendencias tecnológicas en gestión de inventarios para 2025</h2>
        <p>Desde inteligencia artificial hasta IoT, conoce las principales tecnologías que transformarán la forma de administrar inventarios en los próximos años.</p>
        <a class="btn" href="Blogs/blog6.php">Leer más</a>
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
