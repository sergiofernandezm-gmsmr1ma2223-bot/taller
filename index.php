<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller - Panel Principal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1>Sistema de Gestión del Taller</h1>
            <p>Panel de control principal • <?php echo date('d/m/Y'); ?></p>
        </div>

        <div class="stats">
            <?php
            $tablas = [
                'marca' => ['nombre' => 'Marcas', 'icono' => '🚗'],
                'proveedor' => ['nombre' => 'Proveedores', 'icono' => '🏢'],
                'trabajadores' => ['nombre' => 'Trabajadores', 'icono' => '👥'],
                'estado' => ['nombre' => 'Estados', 'icono' => '📊']
            ];

            foreach ($tablas as $tabla => $info) {
                $result = mysqli_query($con, "SELECT COUNT(*) as total FROM $tabla");
                $count = $result ? mysqli_fetch_assoc($result)['total'] : 0;
                echo "
                <div class='stat-item'>
                    <h3>$count</h3>
                    <p>{$info['icono']} {$info['nombre']}</p>
                </div>";
            }
            ?>
        </div>

        <div class="card">
            <h2>Acceso Rápido</h2>
            <p>Utiliza el menú lateral para navegar por todas las secciones del sistema.</p>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($con); ?>