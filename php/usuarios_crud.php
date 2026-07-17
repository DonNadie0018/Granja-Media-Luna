<?php
session_start();
require_once 'conexion.php';

// Solo admin puede crear usuarios
if (!isset($_SESSION['usuario_id']) && $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $rol = ($_POST['rol'] === 'admin') ? 'admin' : 'empleado';

    // Validación
    if (empty($nombre_usuario) || empty($contrasena)) {
        die("Error: Nombre de usuario y contraseña son obligatorios.");
    }
    if (strlen($contrasena) < 6) {
        die("Error: La contraseña debe tener al menos 6 caracteres.");
    }

    try {
        if ($accion === 'crear') {
            // Hashear la contraseña automáticamente
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_usuario, contrasena, rol) VALUES (?, ?, ?)");
            $stmt->execute([$nombre_usuario, $contrasena_hash, $rol]);
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            die("Error: El nombre de usuario ya existe.");
        }
        die("Error en el registro: " . htmlspecialchars($e->getMessage()));
    }

    header("Location: ../usuarios.php");
    exit;
}
?>