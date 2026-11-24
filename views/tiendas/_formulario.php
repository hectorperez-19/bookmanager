<?php
/**
 * Formulario compartido por crear.php y editar.php.
 * Espera: $datos (valores del formulario), $errores (array), $esNuevo (bool).
 */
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
            <label for="direccion" class="form-label">Dirección</label>
            <input type="text" id="direccion" name="direccion" maxlength="40"
                   class="form-control<?= claseCampo($errores, 'direccion') ?>"
                   value="<?= e($datos['direccion'] ?? '') ?>">
            <?= errorCampo($errores, 'direccion') ?>
        </div>
        <div class="col-md-3">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input type="text" id="ciudad" name="ciudad" maxlength="20"
                   class="form-control<?= claseCampo($errores, 'ciudad') ?>"
                   value="<?= e($datos['ciudad'] ?? '') ?>">
            <?= errorCampo($errores, 'ciudad') ?>
        </div>
        <div class="col-md-1">
            <label for="estado" class="form-label">Estado</label>
            <input type="text" id="estado" name="estado" maxlength="2"
                   class="form-control text-uppercase<?= claseCampo($errores, 'estado') ?>"
                   value="<?= e($datos['estado'] ?? '') ?>">
            <?= errorCampo($errores, 'estado') ?>
        </div>
        <div class="col-md-2">
            <label for="codigo_postal" class="form-label">Código postal</label>
            <input type="text" id="codigo_postal" name="codigo_postal" maxlength="5" inputmode="numeric"
                   class="form-control<?= claseCampo($errores, 'codigo_postal') ?>"
                   value="<?= e($datos['codigo_postal'] ?? '') ?>">
            <?= errorCampo($errores, 'codigo_postal') ?>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> <?= $esNuevo ? 'Guardar tienda' : 'Guardar cambios' ?>
        </button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
