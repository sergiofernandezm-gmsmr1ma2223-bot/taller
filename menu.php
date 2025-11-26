<?php
// menu.php - MENÚ CORREGIDO Y SEGURO
$paginas = [
    'marcas.php' => 'Marcas',
    'estados.php' => 'Estado',
    'motores.php' => 'Motor',
    'etiquetas.php' => 'Etiqueta',
    'cambios.php' => 'Cambio',
    'plazas.php' => 'Plazas',
    'puertas.php' => 'Puertas',
    'vias.php' => 'Vía',
    'proveedores.php' => 'Proveedores',
    'trabajadores.php' => 'Trabajadores'
];
?>
<div class="sidebar">
    <h2>Menú</h2>
    <?php 
    $current = basename($_SERVER['PHP_SELF']);
    foreach ($paginas as $archivo => $nombre): 
        $active = ($current === $archivo) ? 'active' : '';
    ?>
        <a href="<?= htmlspecialchars($archivo) ?>" class="btn-menu <?= $active ?>">
            <?= htmlspecialchars($nombre) ?>
        </a>
    <?php endforeach; ?>
</div>