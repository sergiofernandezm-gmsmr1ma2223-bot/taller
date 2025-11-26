<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabajadores</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1>Trabajadores</h1>
            <p>Total: <?php echo mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as t FROM trabajadores"))['t']; ?> empleados</p>
        </div>

        <div class="card">
            <?php
            $sql = "SELECT id AS ID, nombre AS Nombre, fechaContratacion AS 'Fecha Contratación' FROM trabajadores ORDER BY fechaContratacion DESC";
            $result = mysqli_query($con, $sql);
            ?>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Fecha Contratación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><strong>#<?= $row['ID'] ?></strong></td>
                                <td><?= htmlspecialchars($row['Nombre']) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['Fecha Contratación'])) ?></td>
                                <td class="actions">
                                    <button class="btn-edit">Editar</button>
                                    <button class="btn-delete">Borrar</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">No hay trabajadores registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($con); ?>