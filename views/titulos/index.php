<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db          = conexion();
$tituloModel = new Titulo($db);
$titulos     = $tituloModel->getAll();

$raiz         = '../../';
$tituloPagina = 'Títulos';
$seccion      = 'titulos';
$migas        = [['texto' => 'Títulos']];

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-success">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
            <i class="bi bi-book me-1"></i> Inventario de libros
            <span class="badge text-bg-secondary ms-1"><?= count($titulos) ?></span>
        </h3>
        <a href="crear.php" class="btn btn-success btn-sm ms-auto">
            <i class="bi bi-plus-lg"></i> Nuevo título
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Ventas</th>
                        <th>Publicación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($titulos === []): ?>
                    <tr>
                        <td colspan="8" class="text-center text-body-secondary py-4">
                            No hay títulos registrados. <a href="crear.php">Agrega el primero</a>.
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($titulos as $t): ?>
                    <tr>
                        <td><span class="codigo"><?= e($t['id_titulo']) ?></span></td>
                        <td class="fw-semibold"><?= e($t['titulo']) ?></td>
                        <td><span class="badge text-bg-light border"><?= e(trim($t['tipo'])) ?></span></td>
                        <td><?= e($t['nombre_pub'] ?? '—') ?></td>
                        <td class="text-end"><?= dinero($t['precio']) ?></td>
                        <td class="text-end"><?= $t['ventas_anuales'] === null ? '—' : number_format((int) $t['ventas_anuales']) ?></td>
                        <td><?= e(date('d/m/Y', strtotime($t['fecha_publicacion']))) ?></td>
                        <td class="acciones text-end">
                            <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"
                               class="btn btn-outline-primary btn-sm" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"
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
