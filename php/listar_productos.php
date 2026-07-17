<?php
require_once 'conexion.php';

try {
    $stmt = $pdo->query("SELECT * FROM productos ORDER BY nombre");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p style='text-align:center; color:#8B5A2B;'>Error al cargar productos.</p>";
    $productos = [];
}
?>

<?php if (empty($productos)): ?>
    <p id="mensaje-vacio" style="text-align: center; width: 100%;">No hay productos disponibles.</p>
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
        </div>
    <?php endforeach; ?>
<?php endif; ?>