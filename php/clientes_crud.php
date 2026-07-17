<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $nombre = trim($_POST['nombre'] ?? '');
    $cedula = trim($_POST['cedula'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');

    if ($accion === 'crear' || $accion === 'editar') {
        if (empty($nombre) || empty($cedula)) {
            die("Error: Nombre y cédula son obligatorios.");
        }
    }

    try {
        if ($accion === 'crear') {
            $stmt = $pdo->prepare("INSERT INTO clientes (nombre, cedula, direccion, telefono, correo) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $cedula, $direccion, $telefono, $correo]);
        } elseif ($accion === 'editar' && $id) {
            $stmt = $pdo->prepare("UPDATE clientes SET nombre = ?, cedula = ?, direccion = ?, telefono = ?, correo = ? WHERE id = ?");
            $stmt->execute([$nombre, $cedula, $direccion, $telefono, $correo, $id]);
        } elseif ($accion === 'eliminar' && $id) {
            $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
            $stmt->execute([$id]);
        } else {
            die("Acción no válida.");
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            die("Error: La cédula ya está registrada en otro cliente.");
        }
        die("Error en la operación: " . htmlspecialchars($e->getMessage()));
    }

    header("Location: ../clientes.php");
    exit;
}
?>