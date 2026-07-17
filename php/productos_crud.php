<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

$es_admin = ($_SESSION['rol'] === 'admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;

    // Solo validar campos si es crear o editar
    if ($accion === 'crear' || $accion === 'editar') {
        $nombre = trim($_POST['nombre'] ?? '');
        $tipo = trim($_POST['tipo'] ?? '');
        $precio = !empty($_POST['precio']) ? (float)$_POST['precio'] : 0;
        $cantidad = !empty($_POST['cantidad_disponible']) ? (int)$_POST['cantidad_disponible'] : 0;

        if (empty($nombre) || empty($tipo) || $precio <= 0 || $cantidad < 0) {
            die("Error: Todos los campos son obligatorios y deben ser válidos.");
        }
    } else {
        // Para eliminar, solo necesitamos el ID
        $nombre = $tipo = '';
        $precio = $cantidad = 0;
    }

    try {
        if ($accion === 'crear') {
            $stmt = $pdo->prepare("INSERT INTO productos (nombre, tipo, precio, cantidad_disponible) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $tipo, $precio, $cantidad]);
        } elseif ($accion === 'editar' && $id) {
            if (!$es_admin) {
                die("Error: Solo el administrador puede editar productos.");
            }
            $stmt = $pdo->prepare("UPDATE productos SET nombre = ?, tipo = ?, precio = ?, cantidad_disponible = ? WHERE id = ?");
            $stmt->execute([$nombre, $tipo, $precio, $cantidad, $id]);
        } elseif ($accion === 'eliminar' && $id) {
            if (!$es_admin) {
                die("Error: Solo el administrador puede eliminar productos.");
            }
            $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
            $stmt->execute([$id]);
        } else {
            die("Acción no válida.");
        }

        // Redirección exitosa
        header("Location: ../productos.php");
        exit;

    } catch (PDOException $e) {
        // Mostrar error amigable (no página en blanco)
        echo "<h2 style='color:red; text-align:center;'>❌ Error al procesar la acción</h2>";
        echo "<p style='text-align:center;'>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p style='text-align:center;'><a href='javascript:history.back()' class='btn'>Volver</a></p>";
        exit;
    }
} else {
    header("Location: ../productos.php");
    exit;
}
?>