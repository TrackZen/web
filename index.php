<?php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>TrackZen</title>
  <meta name="description" content="TrackZen: Soluciones & Servicios" />
  <link rel="stylesheet" href="styles.css" />
  <style>
  /* Loader */
  .loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    flex-direction: column;
    animation: fadeOut 1s ease forwards;
    animation-delay: 4s;
  }

  @keyframes fadeOut {
    to {
      opacity: 0;
      visibility: hidden;
    }
  }

  .loader svg {
    width: 280px;
    height: 280px;
    transform: rotate(-90deg);
  }

  .circle {
    fill: none;
    stroke: url(#gradiente);
    stroke-width: 20;
    stroke-linecap: round;
    stroke-dasharray: 502;
    stroke-dashoffset: 502;
    animation: drawCircle 2.5s ease forwards, colorShift 3s linear forwards;
    filter: url(#paintEffect);
  }

  @keyframes drawCircle {
    0%   { stroke-dashoffset: 502; }
    100% { stroke-dashoffset: 0; }
  }

  @keyframes colorShift {
    0%   { stroke: #ff4081; }
    20%  { stroke: #ff9800; }
    40%  { stroke: #4caf50; }
    60%  { stroke: #2196f3; }
    100% { stroke: #003366; }
  }

  .letters {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.8);
    font-size: 95px;
    font-weight: bold;
    color: #003366;
    opacity: 0;
    animation: showText 1.5s ease forwards, glow 2s ease-in-out infinite alternate;
    animation-delay: 2.2s, 3s;
    text-shadow: 0px 0px 8px rgba(0,0,0,0.15);
  }

  @keyframes showText {
    0%   { opacity: 0; transform: translate(-50%, -50%) scale(0.5) rotate(-5deg); }
    60%  { opacity: 1; transform: translate(-50%, -50%) scale(1.1) rotate(3deg); }
    100% { opacity: 1; transform: translate(-50%, -50%) scale(1) rotate(0deg); }
  }

  @keyframes glow {
    from { text-shadow: 0 0 6px #003366, 0 0 12px #0055aa; }
    to   { text-shadow: 0 0 12px #001f4d, 0 0 18px #003366; }
  }

  /* Oculta el contenido de la página mientras se muestra el loader */
  body.loading main,
  body.loading header,
  body.loading footer {
    display: none;
  }
  </style>
</head>
<body>
    <!-- Pantalla de carga -->
  <div id="loader" class="loader">
    <svg viewBox="0 0 200 200">
      <defs>
        <filter id="paintEffect">
          <feTurbulence type="fractalNoise" baseFrequency="0.8" numOctaves="3" result="noise">
            <animate attributeName="baseFrequency" values="0.8;0.3;0.05" dur="3s" fill="freeze"/>
          </feTurbulence>
          <feDisplacementMap in="SourceGraphic" in2="noise" scale="10">
            <animate attributeName="scale" values="10;6;3;0" dur="3s" fill="freeze"/>
          </feDisplacementMap>
          <feGaussianBlur stdDeviation="2">
            <animate attributeName="stdDeviation" values="2;1;0" dur="3s" fill="freeze"/>
          </feGaussianBlur>
        </filter>

        <linearGradient id="gradiente" x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" stop-color="#ff4081"/>
          <stop offset="100%" stop-color="#003366"/>
        </linearGradient>
      </defs>

      <circle class="circle" cx="100" cy="100" r="80"/>
    </svg>

    <div class="letters">TZ</div>
  </div>

  <!-- Banner dinámico -->
  <div class="top-banner" role="region" aria-live="polite">
    <span id="offer-text" class="offer-pill">Primer mes gratis</span>
    <span>— ofertas limitadas</span>
  </div>

  <header>
    <a href="index.php" class="logo" style="text-decoration:none; color:inherit;">
        <img width="70" height="50" viewBox="0 0 24 24" fill="none" src="img/LogoTZ.jpeg" aria-hidden>
        <div>
            <div style="font-size:16px">Track<span>Zen</span></div>
            <div style="font-size:12px;color:var(--muted);margin-top:2px">Soluciones & Servicios</div>
        </div>
    </a>

    <nav aria-label="Menú principal">
      <a href="index.php">Inicio</a>
      <a href="caracteristicas.php">Características</a>
      <a href="planes.php">Planes</a>
    </nav>

    <div style="display:flex;gap:12px;align-items:center">
      <a class="btn" href="registro.php">Pedir demo</a>
    </div>
  </header>

  <main class="container" id="home">
    <!-- Landing CTA -->
    <section class="landing-cta" aria-labelledby="landing-cta-title">
      <div>
        <h1 id="landing-cta-title">Controla tu inventario en minutos, desde cualquier lugar</h1>
        <p class="muted">Empieza hoy mismo y simplifica la gestión de stock de tu negocio con paneles claros y sincronización en tiempo real.</p>
      </div>
      <div class="cta-actions">
        <a class="btn cta primary" href="registro.php">Prueba gratis 14 días</a>
        <a class="btn cta ghost" href="planes.php">Ver planes</a>
      </div>
    </section>

    <section class="hero">
      <div>
        <span class="eyebrow">Nuevo • Plataforma + Servicios</span>
        <h1>Control total de tus inventarios — simple, rápido y seguro</h1>
        <p class="lead">TrackZen es un sistema integral de inventarios que centraliza entradas, salidas y movimientos de stock, genera reportes automáticos y te ayuda a reducir pérdidas, optimizar compras y mejorar la disponibilidad de productos.</p>

        <div class="card" id="features">
          <strong>¿Qué es?</strong>
          <p class="muted" style="margin:8px 0 0">Un software en la nube + servicio de configuración y soporte que permite a comercios y empresas gestionar su inventario en tiempo real, con integración a código de barras y notificaciones automáticas.</p>

          <div class="features-grid" style="margin-top:12px">
            <div class="feature">Gestión centralizada</div>
            <div class="feature">Reportes en tiempo real</div>
            <div class="feature">Integración con POS</div>
            <div class="feature">Alertas de stock</div>
          </div>
        </div>

        <div style="margin-top:22px;color:var(--muted);font-size:14px">
          <strong>Principales beneficios:</strong>
          <ul style="margin:8px 0 0;padding-left:18px;color:var(--muted)">
            <li>Reducción de pérdidas y rupturas de stock.</li>
            <li>Optimización de pedidos y rotación de inventario.</li>
            <li>Visibilidad en tiempo real desde cualquier dispositivo.</li>
            <li>Soporte técnico y configuración inicial incluidos.</li>
          </ul>
        </div>
      </div>

      <aside class="right-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <img src="img/imagen_inventario1.jpg" alt="inventario1" />
          </div>
        </div>
      </aside>
    </section>

    <!-- Plans -->
    <section id="planes">
      <h2 style="margin-top:36px">Planes pensados para tu negocio</h2>
      <p class="muted">Elige entre planes mensuales o anuales. Todos incluyen soporte y acceso a panel web.</p>

      <div class="plans">
        <div class="plan">
          <h3>Básico</h3>
          <div style="font-weight:800;font-size:20px">$10000 / mes</div>
          <ul>
            <li>Hasta 2 usuarios</li>
            <li>Control de stock básico</li>
            <li>Exportación a CSV</li>
          </ul>
          <a class="btn" href="planes.php">Contratar</a>
        </div>

        <div class="plan">
          <h3>Premium</h3>
          <div style="font-weight:800;font-size:20px">$25000 / mes</div>
          <ul>
            <li>Usuarios ilimitados</li>
            <li>Alertas inteligentes</li>
            <li>Integraciones POS</li>
          </ul>
          <a class="btn" href="planes.php">Contratar</a>
        </div>

        <div class="plan">
          <h3>Empresarial</h3>
          <div style="font-weight:800;font-size:20px">$50000 / mes</div>
          <ul>
            <li>Implementación personalizada</li>
            <li>Formación in situ</li>
            <li>Soporte prioritario</li>
          </ul>
          <a class="btn" href="planes.php">Hablar con ventas</a>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section style="margin-top:36px">
      <h2>Lo que dicen nuestros clientes</h2>
      <div class="card" style="margin-top:12px">
        <blockquote>"Con InventarioPro redujimos pérdidas y aceleramos la reposición. La visibilidad es increíble."</blockquote>
        <div style="margin-top:10px;font-weight:700">María López • Gerente de tienda</div>
      </div>

      <div class="card" style="margin-top:12px">
        <blockquote>"La implementación fue rápida y el soporte siempre estuvo atento."</blockquote>
        <div style="margin-top:10px;font-weight:700">Andrés Gómez • Almacenes Rápidos</div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <strong>TrackZen</strong>
          <div class="muted" style="margin-top:6px">© 2025 TrackZen. Todos los derechos reservados.</div>
        </div>
        <div class="muted">Cali · Colombia</div>
        <div class="muted">soporte@inventariopro.com · +57 300 0000000</div>
      </div>
    </div>
    <div class="social-icons">
      <a href="https://www.facebook.com/share/174sroVnqU/" target="_blank" class="social-btn">
        <img width="35" height="35" src="img/facebook.png" alt="Facebook" />
      </a>

      <a href="https://www.instagram.com/trackzen_" target="_blank" class="social-btn">
        <img width="40" height="40" src="img/instagram logo.jpg" alt="Instagram" />
      </a>

      <a href="https://x.com/TrackZen__?t=tG7LmtK9OV51E3uSPOF37A&s=09" target="_blank" class="social-btn">
        <img width="35" height=35" src="img/xlogo.jpg" alt="Twitter" />
      </a>
    </div>
  </footer>

  <script>
    // Banner dinámico (cambia el texto cada 4 segundos)
    (function(){
      const offers = ['Primer mes gratis', '20% de descuento en plan anual'];
      let idx = 0;
      const el = document.getElementById('offer-text');
      if (!el) return;
      setInterval(() => {
        idx = (idx + 1) % offers.length;
        el.textContent = offers[idx];
      }, 4000);
    })();
  </script>
  <script>
  // Al cargar, activa clase 'loading' para ocultar contenido
  document.body.classList.add('loading');

  // Después de 4 segundos, oculta el loader y muestra el contenido
  window.addEventListener('load', function () {
    setTimeout(() => {
      document.getElementById('loader').style.display = 'none';
      document.body.classList.remove('loading');
    }, 4000); // mismo tiempo que el delay del fadeOut
  });
  </script>

</body>
</html>