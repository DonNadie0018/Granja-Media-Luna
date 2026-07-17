<?php
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Iniciar Sesión - Granja Media Luna</title>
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
        <li><a href="index.php">Inicio</a></li>
        <li><a href="productos.php">Productos</a></li>
        <li><a href="clientes.php">Clientes</a></li>
        <li><a href="facturacion.php">Facturación</a></li>
        <li><a href="contacto.html">Contacto</a></li>
        <li><a href="usuarios.php">Usuarios</a></li>
        <li><a href="login.php" class="active">Iniciar Sesión</a></li>
      </ul>
    </div>
  </nav>

  <main>
    <section class="form-container">
      <h2 class="section-title">Iniciar Sesión</h2>
      <form action="php/login.php" method="POST">
        <div class="form-group">
          <label for="usuario">Nombre de usuario</label>
          <input type="text" id="usuario" name="usuario" required />
        </div>
        <div class="form-group">
          <label for="contrasena">Contraseña</label>
          <input type="password" id="contrasena" name="contrasena" required />
        </div>
        <button type="submit" class="btn">Ingresar</button>
      </form>
      <?php if ($error): ?>
        <p style="color: #F44336; text-align: center; margin-top: 1rem; font-weight: bold;">
          ❌ Usuario o contraseña incorrectos.
        </p>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <div class="container">
      <p>&copy; 2025 Granja Media Luna. Todos los derechos reservados.</p>
    </div>
  </footer>
</body>
</html>