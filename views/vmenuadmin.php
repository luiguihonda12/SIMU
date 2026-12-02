<?php
/**
 * ============================================================
 * VISTA - MENÚ PRINCIPAL ADMINISTRADOR
 * ============================================================
 */
require_once __DIR__ . '/../controllers/cmenuadmin.php';

$cMenuAdmin = new Cmenuadmin();
$datMenuAdmin = $cMenuAdmin->index();

$opciones = $datMenuAdmin['opciones'];
$usuario  = $datMenuAdmin['usuario'];
?>

<div class="dashboard-container admin-hub">
    <header class="dash-header">
        <h1 class="dash-title"><i class="fas fa-th-large"></i> Panel Principal</h1>
        <p class="dash-subtitle">
            Bienvenido, <?= htmlspecialchars($usuario); ?>. Selecciona el módulo que deseas administrar.
        </p>
    </header>

    <div class="row g-3 g-md-4">
        <?php foreach ($opciones as $opcion) { ?>
            <div class="col-12 col-sm-6 col-xl-4">
                <a href="<?= htmlspecialchars($opcion['url']); ?>"
                   class="simu-service-card admin-hub-card <?= htmlspecialchars($opcion['color']); ?>">
                    <div class="d-flex align-items-start gap-3">
                        <div class="simu-service-icon">
                            <i class="<?= htmlspecialchars($opcion['icono']); ?>"></i>
                        </div>
                        <div>
                            <span class="simu-service-title"><?= htmlspecialchars($opcion['nombre']); ?></span>
                            <p class="simu-service-desc"><?= htmlspecialchars($opcion['descripcion']); ?></p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right simu-service-arrow"></i>
                </a>
            </div>
        <?php } ?>
    </div>
</div>
