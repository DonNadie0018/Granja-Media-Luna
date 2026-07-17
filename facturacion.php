<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'php/conexion.php';

$clientes = $productos = [];
try {
    $stmt = $pdo->query("SELECT id, nombre, cedula FROM clientes ORDER BY nombre");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt = $pdo->query("SELECT id, nombre, tipo, precio FROM productos WHERE cantidad_disponible > 0 ORDER BY nombre");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Facturación - Granja Media Luna</title>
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
        <li><a href="facturacion.php" class="active">Facturación</a></li>
        <li><a href="dashboard.php">📊 Dashboard</a></li>
        <li><a href="usuarios.php">Usuarios</a></li>
        <li><a href="php/logout.php">Cerrar sesión</a></li>
      </ul>
    </div>
  </nav>

  <main>
    <section class="form-container">
      <h2 class="section-title">Generar Nueva Factura</h2>
      <form id="facturaForm" action="php/facturacion_procesar.php" method="POST">
        <div class="form-group">
          <label for="id_cliente">Cliente</label>
          <select id="id_cliente" name="id_cliente" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($clientes as $c): ?>
              <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?> (<?= $c['cedula'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="id_producto">Producto</label>
          <select id="id_producto">
            <option value="">-- Seleccione --</option>
            <?php foreach ($productos as $p): ?>
              <option value="<?= $p['id'] ?>" data-precio="<?= $p['precio'] ?>">
                <?= htmlspecialchars($p['nombre']) ?> - $<?= number_format($p['precio'], 0, ',', '.') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="cantidad">Cantidad</label>
          <input type="number" id="cantidad" min="1" value="1" required />
        </div>

        <button type="button" id="btn-agregar-producto" class="btn">➕ Agregar</button>

        <h3 style="margin-top: 1.5rem;">Detalles</h3>
        <table id="tabla-factura">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Cant.</th>
              <th>P. Unit.</th>
              <th>Subtotal</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="cuerpo-factura"></tbody>
          <tfoot>
            <tr>
              <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
              <td id="total-factura">$0</td>
              <td></td>
            </tr>
          </tfoot>
        </table>

        <input type="hidden" name="productos_json" id="productos_json" />
        <input type="hidden" name="total" id="total_input" />

        <div style="margin-top: 1.5rem;">
          <button type="submit" class="btn">✅ Guardar Factura</button>
        </div>
      </form>
    </section>
  </main>

  <footer>
    <div class="container">
      <p>&copy; 2025 Granja Media Luna. Todos los derechos reservados.</p>
    </div>
  </footer>

  <script src="js/facturacion.js"></script>
</body>
</html>