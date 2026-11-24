<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db          = conexion();
$tiendaModel = new Tienda($db);

$id     = (string) ($_GET['id'] ?? $_POST['id'] ?? '');
$tienda = $tiendaModel->getById($id);

if ($tienda === null) {
    flash('warning', 'La tienda que intentas eliminar no existe.');
    redirigir('index.php');
}

// Paso 2: ejecución (solo por POST, después de confirmar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        flash('danger', 'La sesión expiró. Intenta eliminar de nuevo.');
    } elseif ($tiendaModel->delete($id)) {
        flash('success', 'Tienda "' . $tienda['nombre_tienda'] . '" eliminada.');
    } else {
        $err = $tiendaModel->getErrores();
        flash('danger', $err['general'] ?? 'No se pudo eliminar la tienda.');
    }
    redirigir('index.php');
}

// Paso 1: confirmación
$raiz         = '../../';
$tituloPagina = 'Eliminar tienda';
$seccion      = 'tiendas';
$migas        = [['texto' => 'Tiendas', 'url' => 'index.php'], ['texto' => 'Eliminar']];

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-danger" style="max-width: 640px;">
    <div class="card-header">
        <h3 class="card-title mb-0"><i class="bi bi-exclamation-triangle me-1"></i> Confirmar eliminación</h3>
    </div>
    <div class="card-body">
        <p>¿Seguro que quieres eliminar esta tienda? Esta acción no se puede deshacer.</p>
        <dl class="row mb-0">
            <dt class="col-sm-4">Código</dt>
            <dd class="col-sm-8 codigo"><?= e($tienda['id_tienda']) ?></dd>
            <dt class="col-sm-4">Nombre</dt>
            <dd class="col-sm-8"><?= e($tienda['nombre_tienda']) ?></dd>
            <dt class="col-sm-4">Ubicación</dt>
            <dd class="col-sm-8">
                <?= e(implode(', ', array_filter([$tienda['direccion'], $tienda['ciudad'], $tienda['estado']]))) ?: '—' ?>
            </dd>
        </dl>
    </div>
    <div class="card-footer">
        <form method="post" class="d-flex gap-2">
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= e($tienda['id_tienda']) ?>">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
