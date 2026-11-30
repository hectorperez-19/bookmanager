<?php
/**
 * Formulario compartido por crear.php y editar.php.
 * Espera: $datos, $errores, $esNuevo y $publicadores (desde Titulo::getPublicadores()).
 */
$tipoActual  = trim((string) ($datos['tipo'] ?? 'UNDECIDED'));
$fechaActual = substr((string) ($datos['fecha_pub'] ?? date('Y-m-d')), 0, 10);
$conContrato = ($datos['contrato'] ?? ($esNuevo ? '1' : '0')) === '1';
?>
<?php if (isset($errores['general'])): ?>
    <div class="alert alert-danger"><?= e($errores['general']) ?></div>
<?php endif; ?>

<form method="post" novalidate>
    <?= campoCsrf() ?>
    <div class="row g-3">
        <div class="col-md-3">
            <label for="id_titulo" class="form-label">Código <span class="text-danger">*</span></label>
            <input type="text" id="id_titulo" name="id_titulo" maxlength="6"
                   class="form-control codigo text-uppercase<?= claseCampo($errores, 'id_titulo') ?>"
                   value="<?= e($datos['id_titulo'] ?? '') ?>"
                   <?= $esNuevo ? 'required' : 'readonly' ?>>
            <?= errorCampo($errores, 'id_titulo') ?>
            <div class="form-text"><?= $esNuevo ? '2 letras + 4 dígitos, ej. BU1234.' : 'El código no se puede cambiar.' ?></div>
        </div>
        <div class="col-md-9">
            <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
            <input type="text" id="titulo" name="titulo" maxlength="60" required
                   class="form-control<?= claseCampo($errores, 'titulo') ?>"
                   value="<?= e($datos['titulo'] ?? '') ?>">
            <?= errorCampo($errores, 'titulo') ?>
        </div>

        <div class="col-md-6">
            <label for="id_pub" class="form-label">Editorial <span class="text-danger">*</span></label>
            <select id="id_pub" name="id_pub" required class="form-select<?= claseCampo($errores, 'id_pub') ?>">
                <option value="">— Selecciona una editorial —</option>
                <?php foreach ($publicadores as $pub): ?>
                    <option value="<?= e($pub['id_pub']) ?>"
                        <?= ($datos['id_pub'] ?? '') === $pub['id_pub'] ? 'selected' : '' ?>>
                        <?= e($pub['nombre_pub']) ?> (<?= e($pub['id_pub']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?= errorCampo($errores, 'id_pub') ?>
        </div>
        <div class="col-md-6">
            <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
            <select id="tipo" name="tipo" required class="form-select<?= claseCampo($errores, 'tipo') ?>">
                <?php foreach (Titulo::TIPOS as $valor => $etiqueta): ?>
                    <option value="<?= e($valor) ?>" <?= $tipoActual === $valor ? 'selected' : '' ?>>
                        <?= e($etiqueta) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= errorCampo($errores, 'tipo') ?>
        </div>

        <div class="col-md-3">
            <label for="precio" class="form-label">Precio (US$)</label>
            <input type="number" id="precio" name="precio" min="0" step="0.01"
                   class="form-control<?= claseCampo($errores, 'precio') ?>"
                   value="<?= e($datos['precio'] ?? '') ?>">
            <?= errorCampo($errores, 'precio') ?>
        </div>
        <div class="col-md-3">
            <label for="avance" class="form-label">Avance (US$)</label>
            <input type="number" id="avance" name="avance" min="0" step="0.01"
                   class="form-control<?= claseCampo($errores, 'avance') ?>"
                   value="<?= e($datos['avance'] ?? '') ?>">
            <?= errorCampo($errores, 'avance') ?>
        </div>
        <div class="col-md-3">
            <label for="total_ventas" class="form-label">Total de ventas</label>
            <input type="number" id="total_ventas" name="total_ventas" min="0" step="1"
                   class="form-control<?= claseCampo($errores, 'total_ventas') ?>"
                   value="<?= e($datos['total_ventas'] ?? '') ?>">
            <?= errorCampo($errores, 'total_ventas') ?>
        </div>
        <div class="col-md-3">
            <label for="fecha_pub" class="form-label">Fecha de publicación <span class="text-danger">*</span></label>
            <input type="date" id="fecha_pub" name="fecha_pub" required
                   class="form-control<?= claseCampo($errores, 'fecha_pub') ?>"
                   value="<?= e($fechaActual) ?>">
            <?= errorCampo($errores, 'fecha_pub') ?>
        </div>

        <div class="col-md-9">
            <label for="notas" class="form-label">Notas</label>
            <textarea id="notas" name="notas" rows="2" maxlength="255"
                      class="form-control<?= claseCampo($errores, 'notas') ?>"><?= e($datos['notas'] ?? '') ?></textarea>
            <?= errorCampo($errores, 'notas') ?>
        </div>
        <div class="col-md-3 d-flex align-items-center">
            <div class="form-check form-switch mt-md-4">
                <input class="form-check-input" type="checkbox" role="switch" id="contrato" name="contrato" value="1"
                       <?= $conContrato ? 'checked' : '' ?>>
                <label class="form-check-label" for="contrato">Contrato firmado</label>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-lg"></i> <?= $esNuevo ? 'Guardar título' : 'Guardar cambios' ?>
        </button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
