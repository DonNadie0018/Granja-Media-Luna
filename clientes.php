<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'php/conexion.php';

try {
    $stmt = $pdo->query("SELECT * FROM clientes ORDER BY nombre");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $clientes = [];
}

$cliente_editando = null;
if (isset($_GET['editar_id'])) {
    $id = (int)$_GET['editar_id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        $cliente_editando = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Clientes - Granja Media Luna</title>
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
        <li><a href="clientes.php" class="active">Clientes</a></li>
        <li><a href="facturacion.php">Facturación</a></li>
        <li><a href="dashboard.php">📊 Dashboard</a></li>
        <li><a href="usuarios.php">Usuarios</a></li>
        <li><a href="php/logout.php">Cerrar sesión</a></li>
      </ul>
    </div>
  </nav>

  <main>
    <section class="form-container">
      <h2 class="section-title"><?= $cliente_editando ? 'Editar Cliente' : 'Registrar Nuevo Cliente' ?></h2>
      <form action="php/clientes_crud.php" method="POST">
        <input type="hidden" name="accion" value="<?= $cliente_editando ? 'editar' : 'crear' ?>" />
        <?php if ($cliente_editando): ?>
          <input type="hidden" name="id" value="<?= $cliente_editando['id'] ?>" />
        <?php endif; ?>

        <div class="form-group">
          <label for="nombre">Nombre completo</label>
          <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($cliente_editando['nombre'] ?? '') ?>" required />
        </div>
        <div class="form-group">
          <label for="cedula">Cédula o NIT</label>
          <input type="text" id="cedula" name="cedula" value="<?= htmlspecialchars($cliente_editando['cedula'] ?? '') ?>" required />
        </div>
        <div class="form-group">
          <label for="direccion">Dirección</label>
          <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($cliente_editando['direccion'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="telefono">Teléfono</label>
          <input type="tel" id="telefono" name="telefono" value="<?= htmlspecialchars($cliente_editando['telefono'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="correo">Correo electrónico</label>
          <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($cliente_editando['correo'] ?? '') ?>" />
        </div>
        <div class="form-buttons">
          <button type="submit" class="btn"><?= $cliente_editando ? 'Guardar Cambios' : 'Registrar Cliente' ?></button>
          <?php if ($cliente_editando): ?>
            <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
          <?php endif; ?>
        </div>
      </form>
    </section>

    <section class="container" style="margin-top: 2rem;">
      <h2 class="section-title">Clientes Registrados</h2>
      <?php if (empty($clientes)): ?>
        <p style="text-align: center;">No hay clientes registrados.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Cédula</th>
              <th>Teléfono</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($clientes as $c): ?>
              <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['nombre']) ?></td>
                <td><?= htmlspecialchars($c['cedula']) ?></td>
                <td><?= htmlspecialchars($c['telefono'] ?? '—') ?></td>
                <td>
                  <form action="clientes.php" method="GET" style="display:inline;">
                    <input type="hidden" name="editar_id" value="<?= $c['id'] ?>" />
                    <button type="submit" class="action-btn edit-btn">✏️ Actualizar</button>
                  </form>
                  <form action="php/clientes_crud.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar cliente?')">
                    <input type="hidden" name="accion" value="eliminar" />
                    <input type="hidden" name="id" value="<?= $c['id'] ?>" />
                    <button type="submit" class="action-btn delete-btn">🗑️ Eliminar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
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