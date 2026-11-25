<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db           = conexion();
$tituloModel  = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$id     = (string) ($_GET['id'] ?? '');
$titulo = $tituloModel->getById($id);

if ($titulo === null) {
    flash('warning', 'El título que intentas editar no existe.');
    redirigir('index.php');
}

$datos   = $titulo;   // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST + ['id_titulo' => $id];

    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tituloModel->update($id, $_POST)) {
        flash('success', 'Título "' . trim($_POST['titulo']) . '" actualizado correctamente.');
        redirigir('index.php');
    } else {
        $errores = $tituloModel->getErrores();
    }
}

$datos['id_titulo'] = $id;

$raiz         = '../../';
$tituloPagina = 'Editar título';
$seccion      = 'titulos';
$migas        = [['texto' => 'Títulos', 'url' => 'index.php'], ['texto' => 'Editar']];
$esNuevo      = false;

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="bi bi-pencil-square me-1"></i> Editar: <?= e($titulo['titulo']) ?>
        </h3>
    </div>
    <div class="card-body">
        <?php require __DIR__ . '/_formulario.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
