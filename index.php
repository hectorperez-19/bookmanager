<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db          = conexion();
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas      = $tiendaModel->contar();
$totalTitulos      = $tituloModel->contar();
$totalPublicadores = $tituloModel->contarPublicadores();
$precioPromedio    = $tituloModel->precioPromedio();
$masVendidos       = $tituloModel->masVendidos(5);
$tiendas           = $tiendaModel->conUnidadesVendidas(7);

$raiz         = '';
$tituloPagina = 'Panel de control';
$seccion      = 'inicio';
$migas        = [['texto' => 'Panel']];

require __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= $totalTiendas ?></h3>
                <p>Tiendas</p>
            </div>
            <i class="bi bi-shop icono"></i>
            <a href="views/tiendas/index.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Ver tiendas <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?= $totalTitulos ?></h3>
                <p>Títulos</p>
            </div>
            <i class="bi bi-book icono"></i>
            <a href="views/titulos/index.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Ver títulos <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3><?= $totalPublicadores ?></h3>
                <p>Editoriales</p>
            </div>
            <i class="bi bi-building icono"></i>
            <span class="small-box-footer">Tabla publicadores</span>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3><?= dinero($precioPromedio) ?></h3>
                <p>Precio promedio</p>
            </div>
            <i class="bi bi-cash-coin icono"></i>
            <span class="small-box-footer">Calculado con AVG(precio)</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-graph-up-arrow me-1"></i> Títulos más vendidos</h3>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>Título</th><th>Editorial</th><th class="text-end">Ventas</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($masVendidos as $libro): ?>
                        <tr>
                            <td><?= e($libro['titulo']) ?></td>
                            <td class="text-body-secondary"><?= e($libro['nombre_pub'] ?? '—') ?></td>
                            <td class="text-end fw-semibold"><?= number_format((int) $libro['total_ventas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-geo-alt me-1"></i> Unidades vendidas por tienda</h3>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($tiendas as $tienda): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <?= e($tienda['nombre_tienda']) ?>
                            <span class="d-block text-body-secondary small">
                                <?= e(implode(', ', array_filter([$tienda['ciudad'], $tienda['estado']]))) ?>
                            </span>
                        </span>
                        <span class="badge text-bg-primary rounded-pill"><?= number_format((int) $tienda['unidades']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="card-footer text-end">
                <a href="views/tiendas/index.php">Administrar tiendas</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
