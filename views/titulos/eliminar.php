<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db          = conexion();
$tituloModel = new Titulo($db);

$id     = (string) ($_GET['id'] ?? $_POST['id'] ?? '');
$titulo = $tituloModel->getById($id);

if ($titulo === null) {
    flash('warning', 'El título que intentas eliminar no existe.');
    redirigir('index.php');
}

// Paso 2: ejecución (solo por POST, después de confirmar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        flash('danger', 'La sesión expiró. Intenta eliminar de nuevo.');
    } elseif ($tituloModel->delete($id)) {
        flash('success', 'Título "' . $titulo['titulo'] . '" eliminado.');
    } else {
        $err = $tituloModel->getErrores();
        flash('danger', $err['general'] ?? 'No se pudo eliminar el título.');
    }
    redirigir('index.php');
}

// Paso 1: confirmación
$relacionados = $tituloModel->contarRelacionados($id);

$raiz         = '../../';
$tituloPagina = 'Eliminar título';
$seccion      = 'titulos';
$migas        = [['texto' => 'Títulos', 'url' => 'index.php'], ['texto' => 'Eliminar']];

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-danger" style="max-width: 640px;">
    <div class="card-header">
        <h3 class="card-title mb-0"><i class="bi bi-exclamation-triangle me-1"></i> Confirmar eliminación</h3>
    </div>
    <div class="card-body">
        <?php if ($relacionados > 0): ?>
            <div class="alert alert-warning">
                Este título tiene <?= $relacionados ?> registros relacionados (ventas, autores o derechos), por eso no se puede eliminar.
            </div>
        <?php else: ?>
            <p>¿Seguro que quieres eliminar este título? Esta acción no se puede deshacer.</p>
        <?php endif; ?>
        <dl class="row mb-0">
            <dt class="col-sm-4">Código</dt>
            <dd class="col-sm-8 codigo"><?= e($titulo['id_titulo']) ?></dd>
            <dt class="col-sm-4">Título</dt>
            <dd class="col-sm-8"><?= e($titulo['titulo']) ?></dd>
            <dt class="col-sm-4">Editorial</dt>
            <dd class="col-sm-8"><?= e($titulo['nombre_pub'] ?? '—') ?></dd>
            <dt class="col-sm-4">Precio</dt>
            <dd class="col-sm-8"><?= dinero($titulo['precio']) ?></dd>
        </dl>
    </div>
    <div class="card-footer">
        <form method="post" class="d-flex gap-2">
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= e($titulo['id_titulo']) ?>">
            <button type="submit" class="btn btn-danger" <?= $relacionados > 0 ? 'disabled' : '' ?>><i class="bi bi-trash"></i> Sí, eliminar</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
