<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if (empty($usuario) || empty($contrasena)) {
        header("Location: ../login.php?error=1");
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, nombre_usuario, contrasena, rol FROM usuarios WHERE nombre_usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($contrasena, $user['contrasena'])) {
            session_regenerate_id(true); // 🔒 Seguridad extra
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre_usuario'];
            $_SESSION['rol'] = $user['rol'];

            header("Location: ../productos.php");
            exit;
        } else {
            header("Location: ../login.php?error=1");
            exit;
        }
    } catch (PDOException $e) {
        error_log("Error en login: " . $e->getMessage());
        header("Location: ../login.php?error=2");
        exit;
    }
} else {
    header("Location: ../login.php");
    exit;
}
?>
