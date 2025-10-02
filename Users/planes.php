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

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TrackZen - Inicio</title>
<link rel="stylesheet" href="../styles.css">
</head>
<body>
<header>
  <div class="logo">
    <a href="indexusers.php" class="logo" style="text-decoration:none; color:inherit;">
      <img width="70" height="50" viewBox="0 0 24 24" fill="none" src="../img/LogoTZ.jpeg" aria-hidden>
      <div>
          <div style="font-size:16px">Track<span>Zen</span></div>
          <div style="font-size:12px;color:var(--muted);margin-top:2px">Soluciones & Servicios</div>
      </div>
    </a>
    </div>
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

  </div>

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
</header>

<div class="container">
  <section class="hero">
    <div>
      <span class="eyebrow">Gestión inteligente</span>
      <h1>Sistema de Inventario para tu negocio</h1>
      <p class="lead">Controla tus productos, optimiza tu tiempo y aumenta la eficiencia con InventarioPro.</p>
      <div class="features-grid">
        <div class="feature">✔ Registro y control de stock</div>
        <div class="feature">✔ Reportes en tiempo real</div>
        <div class="feature">✔ Acceso multiusuario</div>
        <div class="feature">✔ Escalable a tu negocio</div>
      </div>
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
      <img width="300" height="220" src="../img/imagen_inventario2.jpg" alt="inventario2"/>
    </div>  
  </section>

  <section class="plans" id="planes">
    <div class="plan">
      <h3>Plan Básico</h3>
      <p class="muted">Ideal para pequeños negocios</p>
      <ul>
        <li>Gestión de inventario simple</li>
        <li>1 usuario</li>
        <li>Soporte por correo</li>
      </ul>
      <button class="btn" onclick="openModal('modalBasico')">Ver más</button>
    </div>

    <div class="plan">
      <h3>Plan Premium</h3>
      <p class="muted">Para negocios en crecimiento</p>
      <ul>
        <li>Reportes avanzados</li>
        <li>Hasta 5 usuarios</li>
        <li>Soporte prioritario</li>
      </ul>
      <button class="btn" onclick="openModal('modalPremium')">Ver más</button>
    </div>

    <div class="plan">
      <h3>Plan Empresarial</h3>
      <p class="muted">La solución completa</p>
      <ul>
        <li>Integraciones avanzadas</li>
        <li>Usuarios ilimitados</li>
        <li>Soporte 24/7</li>
      </ul>
      <button class="btn" onclick="openModal('modalEmpresarial')">Ver más</button>
    </div>
  </section>
</div>

<!-- Modal Básico -->
<div id="modalBasico" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modalBasico')">&times;</span>
    <h2>Plan Básico</h2>
    <p>Perfecto para pequeños comercios o emprendedores.</p>
    <ul>
      <li>Gestión básica de productos y stock.</li>
      <li>Historial de movimientos limitado.</li>
      <li>Un único usuario con acceso completo.</li>
      <li>Soporte por correo en horario laboral.</li>
      <li>Reportes simples en PDF.</li>
    </ul>
    <!-- Botón de compra -->
    <form action="planesform.php" method="POST">
      <input type="hidden" name="plan" value="basico">
      <button type="submit" class="btn">Comprar</button>
    </form>
  </div>
</div>

<!-- Modal Premium -->
<div id="modalPremium" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modalPremium')">&times;</span>
    <h2>Plan Premium</h2>
    <p>Diseñado para negocios en crecimiento.</p>
    <ul>
      <li>Gestión de inventario avanzada con categorías.</li>
      <li>Hasta 5 usuarios con roles diferentes.</li>
      <li>Reportes gráficos en tiempo real.</li>
      <li>Integración con facturación básica.</li>
      <li>Soporte prioritario por chat y correo.</li>
    </ul>
    <form action="planesform.php" method="POST">
      <input type="hidden" name="plan" value="premium">
      <button type="submit" class="btn">Comprar</button>
    </form>
  </div>
</div>

<!-- Modal Empresarial -->
<div id="modalEmpresarial" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modalEmpresarial')">&times;</span>
    <h2>Plan Empresarial</h2>
    <p>La solución integral para grandes empresas.</p>
    <ul>
      <li>Usuarios ilimitados con gestión de permisos personalizados.</li>
      <li>Integraciones con ERP y CRM.</li>
      <li>Reportes avanzados con exportación a Excel y API.</li>
      <li>Soporte técnico 24/7 completo.</li>
      <li>Capacitación inicial y acompañamiento continuo.</li>
    </ul>
    <form action="planesform.php" method="POST">
      <input type="hidden" name="plan" value="empresarial">
      <button type="submit" class="btn">Comprar</button>
    </form>
  </div>
</div>
<footer>
  <div class="container footer-grid">
    <div><strong>TrackZen</strong></div>
    <div class="muted">© 2025 TrackZen · Todos los derechos reservados</div>
  </div>
</footer>

<script>
function openModal(id) {
  document.getElementById(id).style.display = 'block';
}
function closeModal(id) {
  document.getElementById(id).style.display = 'none';
}
// Cerrar modal al hacer click fuera
window.onclick = function(event) {
  document.querySelectorAll('.modal').forEach(m => {
    if (event.target == m) {
      m.style.display = 'none';
    }
  });
}
</script>
</body>
</html>