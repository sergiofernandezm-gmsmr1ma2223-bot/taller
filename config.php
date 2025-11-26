<?php
// config.php - Conexión a la base de datos
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'taller';

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");

// Activar errores (solo en desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>