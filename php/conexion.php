<?php
$servername = "localhost";
$username = "root";
// $puerto = 3308; port=$puerto;
$password = "";
$dbname = "granja_media_luna";

try {
    $pdo = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    error_log("Error de conexión a la BD: " . $e->getMessage());
    die("Base de datos no conectada, verifique e intente de nuevo.");
}
?>
