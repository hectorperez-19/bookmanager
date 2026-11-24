<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db          = conexion();
$tiendaModel = new Tienda($db);

$id     = (string) ($_GET['id'] ?? '');
$tienda = $tiendaModel->getById($id);

if ($tienda === null) {
    flash('warning', 'La tienda que intentas editar no existe.');
    redirigir('index.php');
}

$datos   = $tienda;   // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST + ['id_tienda' => $id];

    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tiendaModel->update($id, $_POST)) {
        flash('success', 'Tienda "' . trim($_POST['nombre_tienda']) . '" actualizada correctamente.');
        redirigir('index.php');
    } else {
        $errores = $tiendaModel->getErrores();
    }
}

$datos['id_tienda'] = $id;

$raiz         = '../../';
$tituloPagina = 'Editar tienda';
$seccion      = 'tiendas';
$migas        = [['texto' => 'Tiendas', 'url' => 'index.php'], ['texto' => 'Editar']];
$esNuevo      = false;

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="bi bi-pencil-square me-1"></i> Editar: <?= e($tienda['nombre_tienda']) ?>
        </h3>
    </div>
    <div class="card-body">
        <?php require __DIR__ . '/_formulario.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
