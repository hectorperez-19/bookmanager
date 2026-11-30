<?php
/**
 * Formulario compartido por crear.php y editar.php.
 * Espera: $datos (valores del formulario), $errores (array), $esNuevo (bool).
 */
$terminoActual = $datos['terminos'] ?? 'Net 30';
?>
<?php if (isset($errores['general'])): ?>
    <div class="alert alert-danger"><?= e($errores['general']) ?></div>
<?php endif; ?>

<form method="post" novalidate>
    <?= campoCsrf() ?>
    <div class="row g-3">
        <div class="col-md-3">
            <label for="id_tienda" class="form-label">Código <span class="text-danger">*</span></label>
            <input type="text" id="id_tienda" name="id_tienda" maxlength="4"
                   class="form-control codigo<?= claseCampo($errores, 'id_tienda') ?>"
                   value="<?= e($datos['id_tienda'] ?? '') ?>"
                   <?= $esNuevo ? 'required' : 'readonly' ?>>
            <?= errorCampo($errores, 'id_tienda') ?>
            <div class="form-text"><?= $esNuevo ? '4 dígitos, ej. 8050.' : 'El código no se puede cambiar.' ?></div>
        </div>
        <div class="col-md-9">
            <label for="nombre_tienda" class="form-label">Nombre de la tienda <span class="text-danger">*</span></label>
            <input type="text" id="nombre_tienda" name="nombre_tienda" maxlength="40" required
                   class="form-control<?= claseCampo($errores, 'nombre_tienda') ?>"
                   value="<?= e($datos['nombre_tienda'] ?? '') ?>">
            <?= errorCampo($errores, 'nombre_tienda') ?>
        </div>

        <div class="col-md-6">
            <label for="direcc_tienda" class="form-label">Dirección</label>
            <input type="text" id="direcc_tienda" name="direcc_tienda" maxlength="40"
                   class="form-control<?= claseCampo($errores, 'direcc_tienda') ?>"
                   value="<?= e($datos['direcc_tienda'] ?? '') ?>">
            <?= errorCampo($errores, 'direcc_tienda') ?>
        </div>
        <div class="col-md-4">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input type="text" id="ciudad" name="ciudad" maxlength="15"
                   class="form-control<?= claseCampo($errores, 'ciudad') ?>"
                   value="<?= e($datos['ciudad'] ?? '') ?>">
            <?= errorCampo($errores, 'ciudad') ?>
        </div>
        <div class="col-md-2">
            <label for="estado" class="form-label">Estado</label>
            <input type="text" id="estado" name="estado" maxlength="2"
                   class="form-control text-uppercase<?= claseCampo($errores, 'estado') ?>"
                   value="<?= e($datos['estado'] ?? '') ?>">
            <?= errorCampo($errores, 'estado') ?>
        </div>

        <div class="col-md-2">
            <label for="pais" class="form-label">País <span class="text-danger">*</span></label>
            <input type="text" id="pais" name="pais" maxlength="3" required
                   class="form-control text-uppercase<?= claseCampo($errores, 'pais') ?>"
                   value="<?= e($datos['pais'] ?? 'USA') ?>">
            <?= errorCampo($errores, 'pais') ?>
        </div>
        <div class="col-md-3">
            <label for="cod_postal" class="form-label">Código postal</label>
            <input type="text" id="cod_postal" name="cod_postal" maxlength="5" inputmode="numeric"
                   class="form-control<?= claseCampo($errores, 'cod_postal') ?>"
                   value="<?= e($datos['cod_postal'] ?? '') ?>">
            <?= errorCampo($errores, 'cod_postal') ?>
        </div>
        <div class="col-md-3">
            <label for="terminos" class="form-label">Términos de pago <span class="text-danger">*</span></label>
            <select id="terminos" name="terminos" required class="form-select<?= claseCampo($errores, 'terminos') ?>">
                <?php foreach (Tienda::TERMINOS as $t): ?>
                    <option value="<?= e($t) ?>" <?= $terminoActual === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
            <?= errorCampo($errores, 'terminos') ?>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> <?= $esNuevo ? 'Guardar tienda' : 'Guardar cambios' ?>
        </button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
