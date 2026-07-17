<?php
session_start();
require_once 'php/conexion.php';

// Cargar productos (siempre visible)
try {
    $stmt = $pdo->query("SELECT * FROM productos ORDER BY nombre");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $productos = [];
}

$logueado = isset($_SESSION['usuario_id']);
$es_admin = $logueado && ($_SESSION['rol'] === 'admin');
$producto_editando = null;

if (isset($_GET['editar_id'])) {
    $id = (int)$_GET['editar_id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        $producto_editando = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Productos - Granja Media Luna</title>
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
        <li><a href="productos.php" class="active">Productos</a></li>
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
    <!-- Catálogo público -->
    <section class="container">
      <h2 class="section-title">Nuestros Productos</h2>
      <p class="section-subtitle">Huevos frescos directamente de nuestra granja</p>
      <div class="product-grid">
        <?php if (empty($productos)): ?>
          <p style="text-align: center; width: 100%;">No hay productos disponibles.</p>
        <?php else: ?>
          <?php foreach ($productos as $p): ?>
            <div class="product-card">
              <?php if ($p['cantidad_disponible'] > 0): ?>
                <div class="product-badge">Disponible</div>
              <?php else: ?>
                <div class="product-badge agotado">Agotado</div>
              <?php endif; ?>
              <h3><?= htmlspecialchars($p['nombre']) ?></h3>
              <p class="product-type">Tipo: <?= htmlspecialchars($p['tipo']) ?></p>
              <p class="product-price">$<?= number_format($p['precio'], 0, ',', '.') ?> <span>por unidad</span></p>
              <p class="product-stock">Stock: <?= (int)$p['cantidad_disponible'] ?> unidades</p>

              <?php if ($es_admin): ?>
                <div style="margin-top: 1rem;">
                  <form action="productos.php" method="GET" style="display:inline;">
                    <input type="hidden" name="editar_id" value="<?= $p['id'] ?>" />
                    <button type="submit" class="action-btn edit-btn" style="padding:0.3rem 0.6rem;font-size:0.85rem;">✏️ Editar</button>
                  </form>
                  <form action="php/productos_crud.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar?')">
                    <input type="hidden" name="accion" value="eliminar" />
                    <input type="hidden" name="id" value="<?= $p['id'] ?>" />
                    <button type="submit" class="action-btn delete-btn" style="padding:0.3rem 0.6rem;font-size:0.85rem;">🗑️ Eliminar</button>
                  </form>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <!-- Panel de gestión (solo logueados) -->
    <?php if ($logueado): ?>
      <section class="form-container admin-only">
        <h2 class="section-title"><?= $producto_editando ? 'Editar Producto' : 'Agregar Nuevo Producto' ?></h2>
        <form action="php/productos_crud.php" method="POST">
          <input type="hidden" name="accion" value="<?= $producto_editando ? 'editar' : 'crear' ?>" />
          <?php if ($producto_editando): ?>
            <input type="hidden" name="id" value="<?= $producto_editando['id'] ?>" />
          <?php endif; ?>

          <div class="form-group">
            <label for="nombre">Nombre del Producto</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($producto_editando['nombre'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="tipo">Tipo</label>
            <input type="text" id="tipo" name="tipo" value="<?= htmlspecialchars($producto_editando['tipo'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="precio">Precio ($)</label>
            <input type="number" id="precio" name="precio" step="0.01" min="0" value="<?= $producto_editando['precio'] ?? '' ?>" required />
          </div>
          <div class="form-group">
            <label for="cantidad_disponible">Cantidad Disponible</label>
            <input type="number" id="cantidad_disponible" name="cantidad_disponible" min="0" value="<?= $producto_editando['cantidad_disponible'] ?? '' ?>" required />
          </div>
          <div class="form-buttons">
            <button type="submit" class="btn"><?= $producto_editando ? 'Guardar Cambios' : 'Agregar Producto' ?></button>
            <?php if ($producto_editando): ?>
              <a href="productos.php" class="btn btn-secondary">Cancelar</a>
            <?php endif; ?>
          </div>
        </form>
      </section>
    <?php endif; ?>
  </main>

  <footer>
    <div class="container">
      <p>&copy; 2025 Granja Media Luna. Todos los derechos reservados.</p>
    </div>
  </footer>
</body>
</html>