<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    die("<h2 style='color:#F44336;text-align:center;'>Acceso denegado</h2>");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../facturacion.php");
    exit;
}

$id_cliente = !empty($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : 0;
$total = !empty($_POST['total']) ? (float)$_POST['total'] : 0;
$productos_json = $_POST['productos_json'] ?? '';

if (!$id_cliente || $total <= 0 || empty($productos_json)) {
    die("<h2 style='color:#F44336;'>Error: Datos incompletos.</h2>
         <p><a href='javascript:history.back()' class='btn'>Volver</a></p>");
}

$productos = json_decode($productos_json, true);
if (!is_array($productos) || empty($productos)) {
    die("<h2 style='color:#F44336;'>Error: Productos inválidos.</h2>
         <p><a href='javascript:history.back()' class='btn'>Volver</a></p>");
}

try {
    $pdo->beginTransaction();

    // Insertar venta
    $stmt = $pdo->prepare("INSERT INTO ventas (id_cliente, total) VALUES (?, ?)");
    $stmt->execute([$id_cliente, $total]);
    $id_venta = $pdo->lastInsertId();

    // Insertar cada detalle
    foreach ($productos as $p) {
        $id_producto = (int)($p['id_producto'] ?? 0);
        $cantidad = (int)($p['cantidad'] ?? 0);
        $subtotal = (float)($p['subtotal'] ?? 0);

        if (!$id_producto || $cantidad <= 0 || $subtotal <= 0) continue;

        $stmt = $pdo->prepare("INSERT INTO detalle_venta (id_venta, id_producto, cantidad, subtotal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_venta, $id_producto, $cantidad, $subtotal]);
    }

    $pdo->commit();

    // Mostrar factura generada
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
      <meta charset="UTF-8" />
      <title>Factura Generada</title>
      <link rel="stylesheet" href="../css/styles.css" />
    </head>
    <body>
      <div class="container" style="margin-top: 2rem;">
        <div style="text-align:center; background:#e8f5e9; padding:1.5rem; border-radius:10px; margin-bottom:2rem;">
          <h1>✅ Factura Generada con Éxito</h1>
          <p><strong>Número de factura:</strong> #<?= $id_venta ?></p>
          <p><strong>Fecha:</strong> <?= date('d/m/Y H:i') ?></p>
          <p><strong>Total:</strong> $<?= number_format($total, 0, ',', '.') ?></p>
        </div>

        <h2>Detalles de la Venta</h2>
        <table style="width:100%; margin-top:1rem;">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Cantidad</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($productos as $p): ?>
              <tr>
                <td><?= htmlspecialchars($p['nombre']) ?></td>
                <td><?= $p['cantidad'] ?></td>
                <td>$<?= number_format($p['subtotal'], 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div style="margin-top:2rem; text-align:center;">
          <a href="../facturacion.php" class="btn">➕ Generar otra factura</a>
          <a href="../index.php" class="btn btn-secondary">🏠 Ir al inicio</a>
        </div>
      </div>
    </body>
    </html>
    <?php

} catch (PDOException $e) {
    $pdo->rollBack();
    die("<h2 style='color:#F44336;'>❌ Error al guardar la factura</h2>
         <p>" . htmlspecialchars($e->getMessage()) . "</p>
         <p><a href='javascript:history.back()' class='btn'>Volver</a></p>");
}