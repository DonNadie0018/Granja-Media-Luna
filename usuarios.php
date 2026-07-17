<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once 'php/conexion.php';

try {
    $stmt = $pdo->query("SELECT id, nombre_usuario, rol FROM usuarios ORDER BY rol, nombre_usuario");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $usuarios = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Usuarios - Granja Media Luna</title>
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
        <li><a href="dashboard.php">📊 Dashboard</a></li>
        <li><a href="usuarios.php" class="active">Usuarios</a></li>
        <li><a href="php/logout.php">Cerrar sesión</a></li>
      </ul>
    </div>
  </nav>

  <main>
    <section class="form-container">
      <h2 class="section-title">Registrar Nuevo Usuario</h2>
      <form action="php/usuarios_crud.php" method="POST">
        <input type="hidden" name="accion" value="crear" />
        <div class="form-group">
          <label for="nombre_usuario">Nombre de usuario</label>
          <input type="text" id="nombre_usuario" name="nombre_usuario" required />
        </div>
        <div class="form-group">
          <label for="contrasena">Contraseña (mín. 6 caracteres)</label>
          <input type="password" id="contrasena" name="contrasena" required minlength="6" />
        </div>
        <div class="form-group">
          <label for="rol">Rol</label>
          <select id="rol" name="rol" required>
            <option value="empleado">Empleado</option>
            <option value="admin">Administrador</option>
          </select>
        </div>
        <button type="submit" class="btn">Registrar Usuario</button>
      </form>
    </section>

    <section class="container" style="margin-top: 2rem;">
      <h2 class="section-title">Usuarios Registrados</h2>
      <?php if (empty($usuarios)): ?>
        <p style="text-align: center;">No hay usuarios registrados.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Usuario</th>
              <th>Rol</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($usuarios as $u): ?>
              <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['nombre_usuario']) ?></td>
                <td><?= ucfirst($u['rol']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <div class="container">
      <p>&copy; 2025 Granja Media Luna. Solo administradores pueden gestionar usuarios.</p>
    </div>
  </footer>
</body>
</html>