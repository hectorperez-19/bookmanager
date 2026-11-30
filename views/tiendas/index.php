<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db          = conexion();
$tiendaModel = new Tienda($db);
$tiendas     = $tiendaModel->getAll();

$raiz         = '../../';
$tituloPagina = 'Tiendas';
$seccion      = 'tiendas';
$migas        = [['texto' => 'Tiendas']];

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-primary">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
            <i class="bi bi-shop me-1"></i> Red de distribución
            <span class="badge text-bg-secondary ms-1"><?= count($tiendas) ?></span>
        </h3>
        <a href="crear.php" class="btn btn-primary btn-sm ms-auto">
            <i class="bi bi-plus-lg"></i> Nueva tienda
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>C.P.</th>
                        <th>Términos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($tiendas === []): ?>
                    <tr>
                        <td colspan="9" class="text-center text-body-secondary py-4">
                            No hay tiendas registradas. <a href="crear.php">Agrega la primera</a>.
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($tiendas as $tienda): ?>
                    <tr>
                        <td><span class="codigo"><?= e($tienda['id_tienda']) ?></span></td>
                        <td class="fw-semibold"><?= e($tienda['nombre_tienda']) ?></td>
                        <td><?= e($tienda['direcc_tienda']) ?></td>
                        <td><?= e($tienda['ciudad']) ?></td>
                        <td><?= e($tienda['estado']) ?></td>
                        <td><?= e($tienda['pais']) ?></td>
                        <td><?= e($tienda['cod_postal']) ?></td>
                        <td><span class="badge text-bg-light border"><?= e($tienda['terminos']) ?></span></td>
                        <td class="acciones text-end">
                            <a href="editar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                               class="btn btn-outline-primary btn-sm" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                               class="btn btn-outline-danger btn-sm" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
