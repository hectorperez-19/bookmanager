<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db          = conexion();
$tiendaModel = new Tienda($db);

$datos   = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;

    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tiendaModel->create($_POST)) {
        flash('success', 'Tienda "' . trim($_POST['nombre_tienda']) . '" registrada correctamente.');
        redirigir('index.php');
    } else {
        $errores = $tiendaModel->getErrores();
    }
}

$raiz         = '../../';
$tituloPagina = 'Nueva tienda';
$seccion      = 'tiendas';
$migas        = [['texto' => 'Tiendas', 'url' => 'index.php'], ['texto' => 'Nueva']];
$esNuevo      = true;

require __DIR__ . '/../../includes/header.php';
?>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0"><i class="bi bi-plus-circle me-1"></i> Registrar tienda</h3>
    </div>
    <div class="card-body">
        <?php require __DIR__ . '/_formulario.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
