<?php
// debug.php - DIAGNÓSTICO COMPLETO
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<pre style='background:#fff;padding:20px;border:1px solid #ccc;'>";
echo "DIAGNÓSTICO DEL SISTEMA\n";
echo str_repeat("=", 50) . "\n\n";

// 1. ¿PHP funciona?
echo "1. PHP: " . phpversion() . "\n";

// 2. ¿Existe config.php?
if (file_exists('config.php')) {
    echo "2. config.php: EXISTE\n";
    require_once 'config.php';
} else {
    die("ERROR: config.php NO EXISTE en la carpeta");
}

// 3. ¿Conexión a BD?
if ($con) {
    echo "3. Conexión a BD: OK (Base: $db)\n";
} else {
    die("ERROR: No se pudo conectar a MySQL");
}

// 4. ¿Existen las tablas?
$tablas = ['marca', 'estado', 'tipomotor', 'tipoetiquetaambiental', 'tipocambio', 'plazas', 'puertas', 'via', 'proveedor', 'trabajadores'];
foreach ($tablas as $tabla) {
    $check = mysqli_query($con, "SHOW TABLES LIKE '$tabla'");
    echo "   - $tabla: " . (mysqli_num_rows($check) > 0 ? "EXISTE" : "NO EXISTE") . "\n";
}

// 5. ¿Datos en marca?
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM marca");
$row = mysqli_fetch_assoc($result);
echo "\n5. Datos en 'marca': " . $row['total'] . " registros\n";

// 6. ¿Errores en archivos?
$archivos = ['menu.php', 'css/style.css', 'marcas.php'];
foreach ($archivos as $archivo) {
    echo "   - $archivo: " . (file_exists($archivo) ? "EXISTE" : "NO EXISTE") . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "ABRE: http://localhost/taller/marcas.php\n";
echo "SI SIGUE EN BLANCO → ENVÍA ESTE RESULTADO\n";
echo "</pre>";
?>