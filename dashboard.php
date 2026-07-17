<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once 'php/conexion.php';

$facturas = $detalle_factura = $factura_seleccionada = null;
try {
    $stmt = $pdo->prepare("
        SELECT v.id, v.fecha, v.total, c.nombre AS cliente
        FROM ventas v
        INNER JOIN clientes c ON v.id_cliente = c.id
        ORDER BY v.fecha DESC LIMIT 50
    ");
    $stmt->execute();
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_GET['ver_factura']) && is_numeric($_GET['ver_factura'])) {
        $id = (int)$_GET['ver_factura'];
        $stmt = $pdo->prepare("
            SELECT v.id, v.fecha, v.total, c.nombre, c.cedula
            FROM ventas v
            INNER JOIN clientes c ON v.id_cliente = c.id
            WHERE v.id = ?
        ");
        $stmt->execute([$id]);
        $factura_seleccionada = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($factura_seleccionada) {
            $stmt = $pdo->prepare("
                SELECT dv.cantidad, dv.subtotal, p.nombre AS producto, p.precio
                FROM detalle_venta dv
                INNER JOIN productos p ON dv.id_producto = p.id
                WHERE dv.id_venta = ?
            ");
            $stmt->execute([$id]);
            $detalle_factura = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - Granja Media Luna</title>
  <link rel="stylesheet" href="css/styles.css" />
  <style>
    .stats-card { background: white; border-radius: 10px; padding: 1.2rem; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    .stats-card .number { font-size: 1.8rem; font-weight: bold; color: var(--verde-principal); }
    .factura-item { background: white; padding: 1rem; margin-bottom: 0.8rem; border-radius: 8px; display: flex; justify-content: space-between; }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <div class="logo-container">
        <img src="img/logo.png" alt="Logo Granja Media Luna" class="logo" />
        <h1>Dashboard Administrativo</h1>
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
        <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
        <li><a href="usuarios.php">Usuarios</a></li>
        <li><a href="php/logout.php">Cerrar sesión</a></li>
      </ul>
    </div>
  </nav>

  <main class="container">
    <h2 class="section-title">Resumen de Ventas</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); gap:1rem; margin-bottom:2rem;">
      <div class="stats-card"><h3>Facturas</h3><div class="number"><?= count($facturas) ?></div></div>
      <div class="stats-card"><h3>Hoy</h3><div class="number"><?= count(array_filter($facturas, fn($f) => strpos($f['fecha'], date('Y-m-d')) === 0)) ?></div></div>
      <div class="stats-card"><h3>Ingresos</h3><div class="number">$<?= number_format(array_sum(array_column($facturas, 'total')), 0, ',', '.') ?></div></div>
    </div>

    <?php if ($factura_seleccionada && $detalle_factura): ?>
      <div class="detalle-factura" style="background:white;padding:1.5rem;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <h3>📄 Factura #<?= $factura_seleccionada['id'] ?></h3>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($factura_seleccionada['nombre']) ?></p>
        <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($factura_seleccionada['fecha'])) ?></p>
        <p><strong>Total:</strong> $<?= number_format($factura_seleccionada['total'], 0, ',', '.') ?></p>
        <table style="width:100%;margin-top:1rem;">
          <thead><tr><th>Producto</th><th>Cant.</th><th>Subtotal</th></tr></thead>
          <tbody><?php foreach ($detalle_factura as $i): ?>
            <tr><td><?= htmlspecialchars($i['producto']) ?></td><td><?= $i['cantidad'] ?></td><td>$<?= number_format($i['subtotal'], 0, ',', '.') ?></td></tr>
          <?php endforeach; ?></tbody>
        </table>
        <div style="margin-top:1.5rem;text-align:center;">
          <a href="dashboard.php" class="btn">← Volver</a>
          <button onclick="window.print()" class="btn">🖨️ Imprimir</button>
        </div>
      </div>
    <?php else: ?>
      <h3>Facturas Recientes</h3>
      <?php if (empty($facturas)): ?>
        <p style="text-align:center;">No hay facturas aún.</p>
      <?php else: ?>
        <?php foreach ($facturas as $f): ?>
          <div class="factura-item">
            <div><strong>#<?= $f['id'] ?></strong><br><small><?= date('d/m/Y', strtotime($f['fecha'])) ?></small></div>
            <div style="text-align:right;">
              <div style="font-weight:bold;color:var(--verde-principal);">$<?= number_format($f['total'], 0, ',', '.') ?></div>
              <a href="?ver_factura=<?= $f['id'] ?>" class="btn" style="padding:0.3rem 0.6rem;font-size:0.85rem;">Ver</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <footer>
    <div class="container">
      <p>&copy; 2025 Granja Media Luna. Panel exclusivo para administrador.</p>
    </div>
  </footer>
</body>
</html>