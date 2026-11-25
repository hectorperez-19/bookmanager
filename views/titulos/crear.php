<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db           = conexion();
$tituloModel  = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$datos   = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;

    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tituloModel->create($_POST)) {
        flash('success', 'Título "' . trim($_POST['titulo']) . '" registrado correctamente.');
        redirigir('index.php');
    } else {
        $errores = $tituloModel->getErrores();
    }
}

$raiz         = '../../';
$tituloPagina = 'Nuevo título';
$seccion      = 'titulos';
$migas        = [['texto' => 'Títulos', 'url' => 'index.php'], ['texto' => 'Nuevo']];
$esNuevo      = true;

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title mb-0"><i class="bi bi-plus-circle me-1"></i> Registrar título</h3>
    </div>
    <div class="card-body">
        <?php require __DIR__ . '/_formulario.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
