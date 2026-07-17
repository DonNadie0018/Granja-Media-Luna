
<?php
/* JUAN DAVID AGUAS*/

session_start();
$logueado = isset($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Granja Media Luna - Productores de Huevos Frescos</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <header>
    <div class="container">
      <div class="logo-container">
        <img src="img/logo.png" alt="Logo Granja Media Luna" class="logo" />
        <h1>Granja Media Luna</h1>
      </div>
    </div>
  </header>

  <nav>
    <div class="container">
      <ul>
        <li><a href="index.php" class="active">Inicio</a></li>
        <li><a href="productos.php">Productos</a></li>
        <?php if ($logueado): ?>
          <li><a href="clientes.php">Clientes</a></li>
          <li><a href="facturacion.php">Facturación</a></li>
          <li><a href="dashboard.php">📊 Dashboard</a></li>
          <li><a href="usuarios.php">Usuarios</a></li>
        <?php endif; ?>
        <li><a href="contacto.html">Contacto</a></li>
        <?php if ($logueado): ?>
          <li><a href="php/logout.php">Cerrar sesión</a></li>
        <?php else: ?>
          <li><a href="login.php">Iniciar Sesión</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <main>
    <section class="hero">
      <div class="hero-content">
        <h2>¡Huevos Frescos y de Alta Calidad!</h2>
        <p>Desde 2010, producimos huevos directamente desde nuestra granja en el Valle del Cauca.</p>
        <a href="productos.php" class="btn">Ver Productos</a>
      </div>
    </section>

    <section class="welcome">
      <div class="container">
        <h3>Bienvenidos a la Granja Media Luna</h3>
        <p>Somos productores de huevos frescos y de alta calidad, comprometidos con la sostenibilidad y el bienestar animal. Nuestros huevos son seleccionados cuidadosamente para garantizar su frescura y sabor.</p>
      </div>
    </section>

    <section class="highlight-section">
      <div class="container">
        <div class="stat-grid">
          <div class="stat-card">
            <span class="stat-icon">🥚</span>
            <strong>+250K</strong>
            <span>Huevos frescos entregados cada mes</span>
          </div>
          <div class="stat-card">
            <span class="stat-icon">🚜</span>
            <strong>100%</strong>
            <span>Producción sostenible y responsable</span>
          </div>
          <div class="stat-card">
            <span class="stat-icon">😊</span>
            <strong>450+</strong>
            <span>Clientes satisfechos en todo el Valle</span>
          </div>
        </div>
      </div>
    </section>

    <section class="services">
      <div class="container">
        <h3>Nuestros Servicios</h3>
        <div class="service-cards">
          <div class="card">
            <span class="card-icon">🥇</span>
            <h4>Productos de Calidad</h4>
            <p>Huevos frescos por tipo y tamaño.</p>
          </div>
          <div class="card">
            <span class="card-icon">⚡</span>
            <h4>Facturación Rápida</h4>
            <p>Genera facturas en segundos.</p>
          </div>
          <div class="card">
            <span class="card-icon">🤝</span>
            <h4>Atención Personalizada</h4>
            <p>Gestión eficiente de clientes.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-section">
      <div class="cta-content">
        <h3>¿Listo para llevar frescura a tu negocio?</h3>
        <p>Conecta con nuestro equipo comercial y descubre cómo podemos abastecerte de huevos frescos, seguros y certificados directamente desde nuestra granja.</p>
        <a href="contacto.html" class="btn">Contactar ahora</a>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <p>&copy; 2025 Granja Media Luna. Todos los derechos reservados.</p>
      <p>Ubicación: Carretera Central, Km 45, Valle del Cauca</p>
    </div>
  </footer>
</body>
</html>